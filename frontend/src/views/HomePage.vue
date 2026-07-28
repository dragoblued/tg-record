<template>
  <div class="booking">
    <h1>Запись онлайн</h1>
    <div class="home-grid">
      <div class="home-card" @click="navigate('booking-by-service')">
        <span class="card-icon">💇</span>
        <span class="card-title">Услуги</span>
      </div>
      <div class="home-card" @click="navigate('staff')">
        <span class="card-icon">👤</span>
        <span class="card-title">Специалисты</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router'

const router = useRouter()

function navigate(page) {
  router.push({ name: page })
}
</script><style scoped>
.booking {
  padding: 16px;
  max-width: 480px;
  margin: 0 auto;
}

h1 {
  font-size: 22px;
  margin-bottom: 16px;
}

.home-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
}

.home-card {
  background: var(--tg-theme-button-color, #3390ec);
  color: var(--tg-theme-button-text-color, #fff);
  border-radius: 12px;
  padding: 24px 16px;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
  cursor: pointer;
  transition: opacity 0.15s;
}
.home-card:active { opacity: 0.8; }
.card-icon { font-size: 32px; }
.card-title { font-size: 16px; font-weight: 600; }
</style>
