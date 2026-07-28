<template>
  <div class="booking">
    <button class="back-btn" @click="goBack">
      {{ step > 1 ? '← Назад' : '← На главную' }}
    </button>

    <!-- Шаг 1: Выбор услуги -->
    <template v-if="step === 1">
      <h1>Выберите услугу</h1>
      <div v-if="loading" class="loading">Загрузка...</div>
      <div v-else class="list">
        <div
          v-for="service in services"
          :key="service.id"
          class="list-item"
          @click="selectService(service)"
        >
          <div class="item-left">
            <span class="item-name">{{ service.name }}</span>
            <span v-if="service.level_label" class="item-level">{{ service.level_label }}</span>
          </div>
          <span class="item-price">{{ service.price }}₽</span>
        </div>
        <div v-if="!services.length" class="empty">Нет услуг</div>
      </div>
    </template>

    <!-- Шаг 2: Выбор специалиста (опционально) -->
    <template v-if="step === 2">
      <h1>Выберите специалиста</h1>
      <div class="selected-summary">
        Услуга: <strong>{{ selectedService.name }}</strong> — {{ selectedService.price }}₽
      </div>
      <div v-if="staffLoading" class="loading">Загрузка...</div>
      <div v-else class="list">
        <div
          class="list-item any-staff"
          @click="selectAnyStaff"
        >
          <span class="item-name">Любой специалист</span>
        </div>
        <div
          v-for="s in staff"
          :key="s.id"
          class="list-item"
          @click="selectStaff(s)"
        >
          <span class="item-name">{{ s.name }}</span>
        </div>
        <div v-if="!staff.length" class="empty">Нет специалистов для этой услуги</div>
      </div>
    </template>

    <!-- Шаг 3: Выбор даты -->
    <template v-if="step === 3">
      <h1>Выберите дату</h1>
      <div class="selected-summary">
        <div>{{ selectedService.name }} — {{ selectedService.price }}₽</div>
        <div v-if="selectedStaff" class="summary-hint">Специалист: {{ selectedStaff.name }}</div>
        <div v-else class="summary-hint">Любой специалист</div>
      </div>
      <div class="date-picker-wrap">
        <input
          type="date"
          :min="today"
          :max="maxDate"
          v-model="selectedDate"
          class="date-input"
        />
      </div>
      <button
        class="btn-primary"
        :disabled="!selectedDate"
        @click="goToSlots"
      >
        Показать слоты
      </button>
    </template>

    <!-- Шаг 4: Выбор слота -->
    <template v-if="step === 4">
      <h1>Выберите время</h1>
      <div class="selected-summary">
        <div>
          {{ selectedService.name }}
          <span v-if="selectedStaff">— {{ selectedStaff.name }}</span>
          <span v-else>— любой специалист</span>
        </div>
        <div class="summary-date">{{ formattedDate }}</div>
      </div>
      <div v-if="slotsLoading" class="loading">Загрузка слотов...</div>
      <div v-if="bookingError" class="error">{{ bookingError }}</div>
      <div v-else class="list">
        <div
          v-for="slot in slots"
          :key="slot.id"
          class="list-item slot-item"
          @click="selectSlot(slot)"
        >
          <span class="slot-time">{{ formatSlotTime(slot.start_time) }}</span>
        </div>
        <div v-if="!slots.length" class="empty">Нет свободных слотов на эту дату</div>
      </div>
    </template>

    <!-- Шаг 5: Подтверждение -->
    <template v-if="step === 5">
      <div class="success">
        <span class="success-icon">✅</span>
        <h1>Вы записаны!</h1>
        <div class="selected-summary">
          <div>{{ selectedService.name }}</div>
          <div v-if="selectedStaff">Специалист: {{ selectedStaff.name }}</div>
          <div>Дата: {{ formattedDate }}</div>
          <div>Время: {{ bookedTime }}</div>
        </div>
        <p class="hint">Подтверждение придёт в чат Telegram</p>
        <button class="btn-primary" @click="closeApp">Закрыть</button>
      </div>
    </template>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { fetchServices, fetchStaff, fetchSlots, bookSlot } from '../api.js'

const router = useRouter()

const step = ref(1)
const services = ref([])
const loading = ref(false)
const staff = ref([])
const staffLoading = ref(false)
const slots = ref([])
const slotsLoading = ref(false)
const bookingError = ref('')

const selectedService = ref(null)
const selectedStaff = ref(null)
const selectedDate = ref('')
const selectedSlot = ref(null)
const bookedTime = ref('')

const today = computed(() => {
  const d = new Date()
  return d.toISOString().split('T')[0]
})

const maxDate = computed(() => {
  const d = new Date()
  d.setDate(d.getDate() + 30)
  return d.toISOString().split('T')[0]
})

const formattedDate = computed(() => {
  if (!selectedDate.value) return ''
  const d = new Date(selectedDate.value + 'T00:00:00')
  return d.toLocaleDateString('ru-RU', {
    weekday: 'short',
    day: 'numeric',
    month: 'long',
  })
})

onMounted(async () => {
  loading.value = true
  try {
    services.value = await fetchServices()
  } finally {
    loading.value = false
  }
})

function goBack() {
  if (step.value > 1) {
    step.value--
  } else {
    router.push({ name: 'home' })
  }
}

function selectService(service) {
  selectedService.value = service
  step.value = 2
  loadStaffForService(service.id)
}

async function loadStaffForService(serviceId) {
  staffLoading.value = true
  try {
    staff.value = await fetchStaff(serviceId)
  } finally {
    staffLoading.value = false
  }
}

function selectStaff(s) {
  selectedStaff.value = s
  step.value = 3
}

function selectAnyStaff() {
  selectedStaff.value = null
  step.value = 3
}

async function goToSlots() {
  if (!selectedDate.value) return
  slotsLoading.value = true
  try {
    slots.value = await fetchSlots(
      selectedService.value.id,
      selectedDate.value,
      selectedStaff.value?.id ?? null,
    )
  } finally {
    slotsLoading.value = false
  }
  step.value = 4
}

async function selectSlot(slot) {
  selectedSlot.value = slot
  bookingError.value = ''

  const payload = {
    service_id: selectedService.value.id,
    date: selectedDate.value,
    slot_id: slot.id,
  }
  if (selectedStaff.value) {
    payload.staff_id = selectedStaff.value.id
  }

  try {
    const result = await bookSlot(payload)
    bookedTime.value = formatSlotTime(slot.start_time)
    step.value = 5
  } catch (e) {
    bookingError.value = 'Не удалось забронировать слот. Попробуйте другой.'
  }
}

function closeApp() {
  if (window.Telegram?.WebApp) {
    window.Telegram.WebApp.close()
  }
}

function formatSlotTime(time) {
  return time.split(' ')[1]?.substring(0, 5) || time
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
.summary-date {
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

.item-left { display: flex; flex-direction: column; gap: 2px; }
.item-name { font-size: 15px; }
.item-level { font-size: 12px; color: var(--tg-theme-hint-color, #999); }
.item-price { font-weight: 600; color: var(--tg-theme-hint-color, #999); }

.slot-item { justify-content: center; }
.slot-time { font-size: 18px; font-weight: 600; }

.loading, .empty {
  text-align: center;
  padding: 24px;
  color: var(--tg-theme-hint-color, #999);
}

.success {
  text-align: center;
  padding: 24px 0;
}
.success-icon {
  font-size: 64px;
  display: block;
  margin-bottom: 16px;
}
.hint {
  color: var(--tg-theme-hint-color, #999);
  font-size: 14px;
  margin: 16px 0 24px;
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
