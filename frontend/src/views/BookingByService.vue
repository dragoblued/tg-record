<template>
  <div class="booking">
    <button class="back-btn" @click="store.goBack(router)">
      {{ store.step > 1 ? '← Назад' : '← На главную' }}
    </button>

    <component :is="stepComponent" />
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useRouter } from 'vue-router'
import { useBookingStore } from '../store/booking.js'
import StepService from '../components/steps/StepService.vue'
import StepStaff from '../components/steps/StepStaff.vue'
import StepDate from '../components/steps/StepDate.vue'
import StepSlot from '../components/steps/StepSlot.vue'
import StepSuccess from '../components/steps/StepSuccess.vue'

const router = useRouter()
const store = useBookingStore()

const stepComponent = computed(() => {
  const map = {
    1: StepService,
    2: StepStaff,
    3: StepDate,
    4: StepSlot,
    5: StepSuccess,
  }
  return map[store.step] || StepService
})
</script>

<style scoped>
.booking {
  padding: 16px;
  max-width: 480px;
  margin: 0 auto;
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
</style>
