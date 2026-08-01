import { defineStore } from 'pinia'
import { fetchServices, fetchStaff, fetchSlots, bookSlot } from '../api.js'

export const useBookingStore = defineStore('booking', {
  state: () => ({
    step: 1,
    services: [],
    staff: [],
    slots: [],
    loading: false,
    staffLoading: false,
    slotsLoading: false,
    bookingError: '',

    selectedService: null,
    selectedStaff: null,
    selectedDate: '',
    selectedSlot: null,
    bookedTime: '',
  }),

  getters: {
    today: (state) => {
      const d = new Date()
      return d.toISOString().split('T')[0]
    },

    maxDate: (state) => {
      const d = new Date()
      d.setDate(d.getDate() + 30)
      return d.toISOString().split('T')[0]
    },

    formattedDate: (state) => {
      if (!state.selectedDate) return ''
      const d = new Date(state.selectedDate + 'T00:00:00')
      return d.toLocaleDateString('ru-RU', {
        weekday: 'short',
        day: 'numeric',
        month: 'long',
      })
    },
  },

  actions: {
    async loadServices(staffId = null) {
      this.loading = true
      try {
        this.services = await fetchServices(staffId)
      } finally {
        this.loading = false
      }
    },

    async loadStaff(serviceId) {
      this.staffLoading = true
      try {
        this.staff = await fetchStaff(serviceId)
      } finally {
        this.staffLoading = false
      }
    },

    async loadSlots() {
      if (!this.selectedDate || !this.selectedService) return
      this.slotsLoading = true
      try {
        this.slots = await fetchSlots(
          this.selectedService.id,
          this.selectedDate,
          this.selectedStaff?.id ?? null,
        )
      } finally {
        this.slotsLoading = false
      }
    },

    async book() {
      if (!this.selectedSlot || !this.selectedService || !this.selectedDate) return

      const payload = {
        service_id: this.selectedService.id,
        date: this.selectedDate,
        slot_id: this.selectedSlot.id,
      }
      if (this.selectedStaff) {
        payload.staff_id = this.selectedStaff.id
      }

      this.bookingError = ''
      try {
        await bookSlot(payload)
        this.bookedTime = this.selectedSlot.start_time.split(' ')[1]?.substring(0, 5) || ''
        this.step = 5
      } catch (e) {
        this.bookingError = 'Не удалось забронировать слот. Попробуйте другой.'
      }
    },

    selectService(service) {
      this.selectedService = service
      this.selectedStaff = null
      this.selectedDate = ''
      this.selectedSlot = null
      this.slots = []
      this.bookingError = ''
      this.step = 2
      this.loadStaff(service.id)
    },

    selectStaff(staff) {
      this.selectedStaff = staff
      this.selectedDate = ''
      this.selectedSlot = null
      this.slots = []
      this.bookingError = ''
      this.step = 3
    },

    selectAnyStaff() {
      this.selectedStaff = null
      this.selectedDate = ''
      this.selectedSlot = null
      this.slots = []
      this.bookingError = ''
      this.step = 3
    },

    async goToSlots() {
      if (!this.selectedDate) return
      await this.loadSlots()
      this.step = 4
    },

    selectSlot(slot) {
      this.selectedSlot = slot
      this.book()
    },

    goBack(router) {
      if (this.step === 5) {
        this.resetAll()
        router.push({ name: 'home' })
        return
      }

      if (this.step > 1) {
        if (this.step === 4) {
          this.selectedSlot = null
          this.slots = []
          this.bookingError = ''
          this.step = 3
        } else if (this.step === 3) {
          this.selectedDate = ''
          this.step = 2
        } else if (this.step === 2) {
          this.selectedStaff = null
          this.step = 1
        }
      } else {
        this.resetAll()
        router.push({ name: 'home' })
      }
    },

    resetAll() {
      this.step = 1
      this.selectedService = null
      this.selectedStaff = null
      this.selectedDate = ''
      this.selectedSlot = null
      this.slots = []
      this.bookingError = ''
      this.bookedTime = ''
    },

    closeApp() {
      if (window.Telegram?.WebApp) {
        window.Telegram.WebApp.close()
      }
    },

    formatSlotTime(time) {
      return time.split(' ')[1]?.substring(0, 5) || time
    },
  },
})
