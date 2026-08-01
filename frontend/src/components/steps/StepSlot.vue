<template>
  <div>
    <h1>Выберите время</h1>
    <div class="selected-summary">
      <div>
        {{ store.selectedService.name }}
        <span v-if="store.selectedStaff">— {{ store.selectedStaff.name }}</span>
        <span v-else>— любой специалист</span>
      </div>
      <div class="summary-date">{{ store.formattedDate }}</div>
    </div>
    <div v-if="store.slotsLoading" class="loading">Загрузка слотов...</div>
    <div v-if="store.bookingError" class="error">{{ store.bookingError }}</div>
    <div v-else class="list">
      <div
        v-for="slot in store.slots"
        :key="slot.id"
        class="list-item slot-item"
        @click="store.selectSlot(slot)"
      >
        <span class="slot-time">{{ store.formatSlotTime(slot.start_time) }}</span>
      </div>
      <div v-if="!store.slots.length" class="empty">Нет свободных слотов на эту дату</div>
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
.summary-date {
  color: var(--tg-theme-hint-color, #999);
  margin-top: 4px;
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

.slot-item { justify-content: center; }
.slot-time { font-size: 18px; font-weight: 600; }

.loading, .empty {
  text-align: center;
  padding: 24px;
  color: var(--tg-theme-hint-color, #999);
}

.error {
  background: #ffe0e0;
  color: #c00;
  border-radius: 10px;
  padding: 12px 16px;
  margin-top: 12px;
  text-align: center;
  font-size: 14px;
}
</style>
