<template>
  <div class="welcome-page">
    <div class="welcome-hero">
      <h1>🌈 Rainbow Direct Selling Inventory System</h1>
      <p class="hero-subtitle">Manage your inventory efficiently and professionally</p>
      
      <div class="hero-buttons">
        <router-link to="/login" class="btn btn-primary btn-large">Sign In</router-link>
        <router-link to="/register" class="btn btn-secondary btn-large">Create Account</router-link>
      </div>
    </div>

    <div class="welcome-features">
      <div class="feature-card">
        <div class="feature-icon">📦</div>
        <h3>Inventory Management</h3>
        <p>Keep track of your products and stock levels with ease</p>
      </div>
      
      <div class="feature-card">
        <div class="feature-icon">💰</div>
        <h3>Sales Tracking</h3>
        <p>Record and monitor all your sales transactions</p>
      </div>
      
      <div class="feature-card">
        <div class="feature-icon">📊</div>
        <h3>Analytics</h3>
        <p>Get insights into your business performance</p>
      </div>
      
      <div class="feature-card">
        <div class="feature-icon">👥</div>
        <h3>Multi-User Support</h3>
        <p>Collaborate with your team seamlessly</p>
      </div>
    </div>
  </div>
</template>

<script setup>
</script>

<style scoped>
.welcome-page {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
  min-height: 100vh;
  padding: 60px 20px;
}

.welcome-hero {
  text-align: center;
  color: white;
  margin-bottom: 80px;
}

.welcome-hero h1 {
  font-size: 3.5rem;
  margin-bottom: 20px;
  font-weight: 800;
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
}

.hero-subtitle {
  font-size: 1.5rem;
  margin-bottom: 40px;
  opacity: 0.95;
}

.hero-buttons {
  display: flex;
  gap: 20px;
  justify-content: center;
  flex-wrap: wrap;
}

.btn {
  padding: 14px 32px;
  border: none;
  border-radius: 6px;
  font-weight: 600;
  text-decoration: none;
  cursor: pointer;
  transition: all 0.3s;
  font-size: 1rem;
}

.btn-primary {
  background: white;
  color: #667eea;
}

.btn-primary:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
}

.btn-secondary {
  background: rgba(255, 255, 255, 0.2);
  color: white;
  border: 2px solid white;
}

.btn-secondary:hover {
  background: rgba(255, 255, 255, 0.3);
  transform: translateY(-3px);
}

.btn-large {
  padding: 16px 40px;
  font-size: 1.1rem;
}

.welcome-features {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 30px;
  max-width: 1200px;
  margin: 0 auto;
}

.feature-card {
  background: white;
  padding: 30px;
  border-radius: 12px;
  text-align: center;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
  transition: transform 0.3s;
}

.feature-card:hover {
  transform: translateY(-5px);
}

.feature-icon {
  font-size: 3rem;
  margin-bottom: 15px;
}

.feature-card h3 {
  font-size: 1.3rem;
  margin-bottom: 15px;
  color: #333;
}

.feature-card p {
  color: #666;
  line-height: 1.6;
}

@media (max-width: 768px) {
  .welcome-hero h1 {
    font-size: 2.2rem;
  }

  .hero-subtitle {
    font-size: 1.1rem;
  }

  .welcome-features {
    gap: 20px;
  }
}
</style>
