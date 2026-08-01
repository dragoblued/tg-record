<template>
  <div>
    <h1>Выберите услугу</h1>
    <div v-if="store.loading" class="loading">Загрузка...</div>
    <div v-else class="list">
      <div
        v-for="service in store.services"
        :key="service.id"
        class="list-item"
        @click="store.selectService(service)"
      >
        <div class="item-left">
          <span class="item-name">{{ service.name }}</span>
          <span v-if="service.level_label" class="item-level">{{ service.level_label }}</span>
        </div>
        <span class="item-price">{{ service.price }}₽</span>
      </div>
      <div v-if="!store.services.length" class="empty">Нет услуг</div>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import { useBookingStore } from '../../store/booking.js'

const store = useBookingStore()

onMounted(async () => {
  await store.loadServices()
})
</script>

<style scoped>
h1 {
  font-size: 22px;
  margin-bottom: 16px;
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
