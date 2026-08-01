<template>
  <div>
    <h1>Выберите дату</h1>
    <div class="selected-summary">
      <div>{{ store.selectedService.name }} — {{ store.selectedService.price }}₽</div>
      <div v-if="store.selectedStaff" class="summary-hint">Специалист: {{ store.selectedStaff.name }}</div>
      <div v-else class="summary-hint">Любой специалист</div>
    </div>
    <div class="date-picker-wrap">
      <input
        type="date"
        :min="store.today"
        :max="store.maxDate"
        v-model="store.selectedDate"
        class="date-input"
      />
    </div>
    <button
      class="btn-primary"
      :disabled="!store.selectedDate"
      @click="store.goToSlots()"
    >
      Показать слоты
    </button>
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
.summary-hint {
  color: var(--tg-theme-hint-color, #999);
  margin-top: 4px;
}

.date-picker-wrap {
  margin-bottom: 16px;
}

.date-input {
  width: 100%;
  padding: 12px 16px;
  border-radius: 10px;
  border: 1px solid var(--tg-theme-hint-color, #ccc);
  background: var(--tg-theme-secondary-bg-color, #fff);
  color: var(--tg-theme-text-color, #000);
  font-size: 16px;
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
.btn-primary:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}
</style>
