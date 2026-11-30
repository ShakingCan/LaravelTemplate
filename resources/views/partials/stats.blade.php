<section class="stats-grid">
    @foreach ($stats as $label => $value)
        <div class="stat-card">
            <div class="stat-label">{{ $label }}</div>
            <span class="stat-number">{{ $value }}</span>
        </div>
    @endforeach
</section>
