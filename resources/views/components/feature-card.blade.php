<div class="feature">
    <div class="feature-icon">{{ $icon ?? '✨' }}</div>
    <h3>{{ $title }}</h3>
    <p>{{ $description }}</p>
</div>

<style>
.feature {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 15px;
    border-left: 4px solid #667eea;
    transition: all 0.3s ease;
    text-align: center;
}

.feature:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
}

.feature-icon {
    font-size: 2rem;
    margin-bottom: 1rem;
}

.feature h3 {
    color: #2c3e50;
    margin-bottom: 0.5rem;
    font-size: 1.1rem;
}

.feature p {
    color: #7f8c8d;
    font-size: 0.9rem;
    line-height: 1.5;
}
</style>