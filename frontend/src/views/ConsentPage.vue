<template>
  <div class="consent-page">
    <h1>Согласие на обработку персональных данных</h1>
    <div class="consent-text">
      <p>
        Нажимая кнопку «Согласен(на)», вы даёте своё согласие на обработку,
        хранение и использование ваших персональных данных, включая:
      </p>
      <ul>
        <li>идентификатор Telegram (chat_id);</li>
        <li>имя пользователя (username);</li>
        <li>данные о записях на услуги (дата, время, специалист, услуга).</li>
      </ul>
      <p>
        Персональные данные обрабатываются исключительно для целей записи
        на услуги и не передаются третьим лицам без вашего согласия.
      </p>
      <p>
        Вы можете отозвать своё согласие, обратившись к администратору.
      </p>
    </div>
    <button class="agree-btn" @click="handleAgree">Согласен(на)</button>
  </div>
</template>

<script setup>
function handleAgree() {
  if (window.Telegram?.WebApp) {
    window.Telegram.WebApp.sendData(JSON.stringify({
      type: 'pd_agree',
    }))
  } else {
    alert('Согласие подтверждено (тестовый режим)')
  }
}
</script>

<style scoped>
.consent-page {
  padding: 16px;
  max-width: 480px;
  margin: 0 auto;
}

h1 {
  font-size: 20px;
  margin-bottom: 16px;
}

.consent-text {
  font-size: 14px;
  line-height: 1.5;
  margin-bottom: 24px;
}

.consent-text p {
  margin-bottom: 12px;
}

.consent-text ul {
  margin: 8px 0 12px 20px;
}

.consent-text li {
  margin-bottom: 4px;
}

.agree-btn {
  display: block;
  width: 100%;
  padding: 14px;
  background: var(--tg-theme-button-color, #3390ec);
  color: var(--tg-theme-button-text-color, #fff);
  border: none;
  border-radius: 12px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: opacity 0.15s;
}
.agree-btn:active {
  opacity: 0.8;
}
</style>
