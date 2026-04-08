<template>
  <div class="guest-layout">
    <div class="auth-container">
      <div class="auth-box">
        <div class="auth-header">
          <h1>🌈 Inventory System</h1>
          <p class="subtitle">Rainbow Direct Selling</p>
        </div>
        <slot></slot>
      </div>
    </div>
  </div>
</template>

<script setup>
</script>

<style scoped>
.guest-layout {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 20px;
}

.auth-container {
  width: 100%;
  max-width: 450px;
}

.auth-box {
  background: white;
  border-radius: 12px;
  padding: 40px;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
}

.auth-header {
  text-align: center;
  margin-bottom: 30px;
}

.auth-header h1 {
  font-size: 2rem;
  margin: 0 0 10px 0;
  color: #333;
}

.subtitle {
  font-size: 0.95rem;
  color: #666;
  margin: 0;
}

@media (max-width: 768px) {
  .auth-box {
    padding: 30px;
  }

  .auth-header h1 {
    font-size: 1.5rem;
  }
}
</style>
