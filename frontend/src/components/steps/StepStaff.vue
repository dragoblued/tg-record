<template>
  <div>
    <h1>Выберите специалиста</h1>
    <div class="selected-summary">
      Услуга: <strong>{{ store.selectedService.name }}</strong> — {{ store.selectedService.price }}₽
    </div>
    <div v-if="store.staffLoading" class="loading">Загрузка...</div>
    <div v-else class="list">
      <div
        class="list-item any-staff"
        @click="store.selectAnyStaff()"
      >
        <span class="item-name">Любой специалист</span>
      </div>
      <div
        v-for="s in store.staff"
        :key="s.id"
        class="list-item"
        @click="store.selectStaff(s)"
      >
        <span class="item-name">{{ s.name }}</span>
      </div>
      <div v-if="!store.staff.length" class="empty">Нет специалистов для этой услуги</div>
    </div>
  </div>
</template>

<script setup>
import { useBookingStore } from '../../store/booking.js'

const store = useBookingStore()
</script>

<style scoped>
h1 {
  font-size: 22px;
  margin-bottom: 16px;
}

.selected-summary {
  background: var(--tg-theme-secondary-bg-color, #f0f0f0);
  border-radius: 10px;
  padding: 12px 16px;
  margin-bottom: 16px;
  font-size: 14px;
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

.any-staff {
  border: 2px dashed var(--tg-theme-hint-color, #ccc);
  background: transparent;
}

.item-name { font-size: 15px; }

.loading, .empty {
  text-align: center;
  padding: 24px;
  color: var(--tg-theme-hint-color, #999);
}
</style>
