<template>
  <div class="booking">
    <button class="back-btn" @click="goHome">← Назад</button>
    <h1>Выберите специалиста</h1>
    <div v-if="loading" class="loading">Загрузка...</div>
    <div v-else class="list">
      <div
        v-for="s in staff"
        :key="s.id"
        class="list-item"
        @click="selectStaff(s)"
      >
        <span class="item-name">{{ s.name }}</span>
      </div>
      <div v-if="!staff.length" class="empty">Нет специалистов</div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { fetchStaff } from '../api.js'

const router = useRouter()
const staff = ref([])
const loading = ref(false)

onMounted(async () => {
  loading.value = true
  try {
    staff.value = await fetchStaff()
  } finally {
    loading.value = false
  }
})

function goHome() {
  router.push({ name: 'home' })
}

function selectStaff(s) {
  if (window.Telegram?.WebApp) {
    window.Telegram.WebApp.sendData(JSON.stringify({ type: 'staff', id: s.id }))
  }
}
</script>

<style scoped>
.booking {
  padding: 16px;
  max-width: 480px;
  margin: 0 auto;
}

h1 {
  font-size: 22px;
  margin-bottom: 16px;
}

.back-btn {
  background: none;
  border: none;
  color: var(--tg-theme-link-color, #3390ec);
  font-size: 15px;
  cursor: pointer;
  margin-bottom: 12px;
  padding: 0;
}

.list {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.list-item {
  background: var(--tg-theme-secondary-bg-color, #fff);
  border-radius: 10px;
  padding: 14px 16px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  cursor: pointer;
}
.list-item:active { opacity: 0.7; }
.item-left { display: flex; flex-direction: column; gap: 2px; }
.item-name { font-size: 15px; }
.item-level { font-size: 12px; color: var(--tg-theme-hint-color, #999); }
.item-price { font-weight: 600; color: var(--tg-theme-hint-color, #999); }

.loading, .empty {
  text-align: center;
  padding: 24px;
  color: var(--tg-theme-hint-color, #999);
}
</style>
