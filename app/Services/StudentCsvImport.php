<?php

namespace App\Services;

use App\Models\MemberProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * FR-006: batch import/update of student records from CSV, in two steps (analyze, then commit).
 * analyze() never writes. commit() re-analyzes the file, so nothing from the preview is trusted.
 *
 * Matching: student_number first; otherwise email. Blank cells never erase existing data.
 * Adviser profiles are never changed, and the `roles` column is never touched.
 */
class StudentCsvImport
{
    public const COLUMNS = ['name', 'email', 'student_number', 'course_year', 'section', 'contact_number', 'birthdate', 'student_status'];
    public const REQUIRED = ['name', 'email', 'student_number'];
    public const MAX_ROWS = 2000;
    public const STATUSES = ['Regular', 'Irregular', 'Dropped', 'Alumni'];

    /** @return array{rows: array<int, array>, counts: array{create:int, update:int, error:int}} */
    public function analyze(string $path): array
    {
        $parsed = $this->read($path);

        $numbers = array_filter(array_column($parsed, 'student_number'));
        $emails = array_filter(array_column($parsed, 'email'));
        $names = array_filter(array_column($parsed, 'name'));

        $byNumber = MemberProfile::with('user')->whereIn('student_number', $numbers)->get()->keyBy('student_number');
        $byEmail = User::with('memberProfile')->whereIn('email', $emails)->get()->keyBy(fn ($u) => Str::lower($u->email));
        $byName = User::whereIn('name', $names)->pluck('id', 'name');

        $rows = [];
        $seenNumbers = [];
        $seenEmails = [];
        $seenNames = [];
        $counts = ['create' => 0, 'update' => 0, 'error' => 0];

        foreach ($parsed as $line => $data) {
            $errors = Validator::make($data, [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
                'student_number' => ['required', 'string', 'max:50'],
                'course_year' => ['nullable', 'string', 'max:100'],
                'section' => ['nullable', 'string', 'max:50'],
                'contact_number' => ['nullable', 'string', 'max:20'],
                'birthdate' => ['nullable', 'date_format:Y-m-d', 'before:today'],
                'student_status' => ['nullable', 'in:' . implode(',', self::STATUSES)],
            ])->errors()->all();

            $action = null;
            $profile = $byNumber[$data['student_number']] ?? null;
            $emailUser = $byEmail[Str::lower($data['email'])] ?? null;
            $nameOwner = $byName[$data['name']] ?? null;

            if (! $errors) {
                foreach (['student_number' => $seenNumbers, 'email' => $seenEmails, 'name' => $seenNames] as $field => $seen) {
                    $key = Str::lower($data[$field]);
                    if (isset($seen[$key])) {
                        $errors[] = "Duplicate {$field} (also on row {$seen[$key]}).";
                    }
                }
                $seenNumbers[Str::lower($data['student_number'])] ??= $line;
                $seenEmails[Str::lower($data['email'])] ??= $line;
                $seenNames[Str::lower($data['name'])] ??= $line;
            }

            if (! $errors) {
                if ($profile) {
                    $action = 'update';
                    if (strtolower((string) $profile->roles) === 'adviser') {
                        $errors[] = 'Adviser accounts cannot be changed by import.';
                    }
                    if ($emailUser && $emailUser->id !== $profile->user_id) {
                        $errors[] = 'Email already belongs to another account.';
                    }
                    if ($nameOwner && $nameOwner !== $profile->user_id) {
                        $errors[] = 'Name is already used by another account (login uses the name).';
                    }
                } elseif ($emailUser) {
                    $action = 'create';
                    if ($emailUser->memberProfile) {
                        $errors[] = 'Email already belongs to a member with a different student number.';
                    }
                } else {
                    $action = 'create';
                    if ($nameOwner) {
                        $errors[] = 'Name is already used by another account (login uses the name).';
                    }
                }
            }

            $counts[$errors ? 'error' : $action]++;
            $rows[$line] = ['data' => $data, 'action' => $errors ? 'error' : $action, 'errors' => $errors];
        }

        return ['rows' => $rows, 'counts' => $counts];
    }

    /** Applies every valid row; error rows are skipped. Returns the counts. */
    public function commit(string $path): array
    {
        $result = $this->analyze($path);

        DB::transaction(function () use ($result) {
            foreach ($result['rows'] as $row) {
                if ($row['action'] === 'update') {
                    $this->update($row['data']);
                } elseif ($row['action'] === 'create') {
                    $this->create($row['data']);
                }
            }
        });

        return $result['counts'];
    }

    private function update(array $d): void
    {
        $profile = MemberProfile::with('user')->where('student_number', $d['student_number'])->firstOrFail();

        $profile->user->update(array_filter(['name' => $d['name']]));
        $profile->update(array_filter(
            array_intersect_key($d, array_flip(['course_year', 'section', 'contact_number', 'birthdate', 'student_status'])),
            fn ($v) => $v !== ''
        ));
    }

    private function create(array $d): void
    {
        // Accounts get a random password and must set their own on first login
        // (the app's existing password_reset_required flow).
        $user = User::where('email', $d['email'])->first() ?? User::create([
            'name' => $d['name'],
            'email' => $d['email'],
            'password' => Str::random(40),
            'password_reset_required' => true,
        ]);

        MemberProfile::create([
            'user_id' => $user->id,
            'student_number' => $d['student_number'],
            'course_year' => $d['course_year'] ?: null,
            'section' => $d['section'] ?: null,
            'contact_number' => $d['contact_number'] ?: null,
            'birthdate' => $d['birthdate'] ?: null,
            'student_status' => $d['student_status'] ?: 'Regular',
            'roles' => 'Student',
        ]);
    }

    /** @return array<int, array<string,string>> keyed by CSV line number */
    private function read(string $path): array
    {
        $handle = fopen($path, 'r');
        $header = $handle ? fgetcsv($handle) : false;

        if (! $header) {
            throw ValidationException::withMessages(['file' => 'The file is empty.']);
        }

        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
        $header = array_map(fn ($h) => Str::snake(Str::lower(trim((string) $h))), $header);

        $missing = array_diff(self::REQUIRED, $header);
        if ($missing) {
            throw ValidationException::withMessages(['file' => 'Missing required column(s): ' . implode(', ', $missing) . '.']);
        }

        $rows = [];
        $line = 1;
        while (($cells = fgetcsv($handle)) !== false) {
            $line++;
            if ($cells === [null] || count(array_filter($cells, fn ($c) => trim((string) $c) !== '')) === 0) {
                continue; // blank line
            }
            if (count($rows) >= self::MAX_ROWS) {
                throw ValidationException::withMessages(['file' => 'Too many rows. Import at most ' . self::MAX_ROWS . ' at a time.']);
            }

            $assoc = array_combine($header, array_pad(array_slice($cells, 0, count($header)), count($header), ''));
            $row = [];
            foreach (self::COLUMNS as $col) {
                $row[$col] = trim((string) ($assoc[$col] ?? ''));
            }
            if ($row['student_status'] !== '') {
                $row['student_status'] = ucfirst(Str::lower($row['student_status']));
            }
            $rows[$line] = $row;
        }
        fclose($handle);

        if (! $rows) {
            throw ValidationException::withMessages(['file' => 'The file has a header but no data rows.']);
        }

        return $rows;
    }
}
