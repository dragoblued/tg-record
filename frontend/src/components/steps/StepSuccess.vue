<template>
  <div class="success">
    <span class="success-icon">✅</span>
    <h1>Вы записаны!</h1>
    <div class="selected-summary">
      <div>{{ store.selectedService.name }}</div>
      <div v-if="store.selectedStaff">Специалист: {{ store.selectedStaff.name }}</div>
      <div>Дата: {{ store.formattedDate }}</div>
      <div>Время: {{ store.bookedTime }}</div>
    </div>
    <p class="hint">Подтверждение придёт в чат Telegram</p>
    <button class="btn-primary" @click="store.closeApp()">Закрыть</button>
  </div>
</template>

<script setup>
import { useBookingStore } from '../../store/booking.js'

const store = useBookingStore()
</script>

<style scoped>
.success {
  text-align: center;
  padding: 24px 0;
}

h1 {
  font-size: 22px;
  margin-bottom: 16px;
}

.success-icon {
  font-size: 64px;
  display: block;
  margin-bottom: 16px;
}

.selected-summary {
  background: var(--tg-theme-secondary-bg-color, #f0f0f0);
  border-radius: 10px;
  padding: 12px 16px;
  margin-bottom: 16px;
  font-size: 14px;
}

.hint {
  color: var(--tg-theme-hint-color, #999);
  font-size: 14px;
  margin: 16px 0 24px;
}

.btn-primary {
  width: 100%;
  padding: 14px;
  border-radius: 10px;
  border: none;
  background: var(--tg-theme-button-color, #3390ec);
  color: var(--tg-theme-button-text-color, #fff);
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
}
</style>
