<script setup lang="ts">
import { reactive, ref } from 'vue'
import { api } from '../services/api'

const form = reactive({ name: '', contact: '', message: '' })
const submitting = ref(false)
const notice = ref('')
const error = ref('')

async function submitInquiry() {
  notice.value = ''
  error.value = ''
  if (!form.name || !form.contact || !form.message) {
    error.value = '请填写姓名、联系方式和需求说明'
    return
  }
  submitting.value = true
  try {
    await api.createInquiry(form)
    notice.value = '已收到你的合作咨询，我们会尽快联系你。'
    form.name = ''
    form.contact = ''
    form.message = ''
  } catch (err) {
    error.value = err instanceof Error ? err.message : '提交失败'
  } finally {
    submitting.value = false
  }
}
</script>

<template>
  <section class="page-hero compact">
    <p>Contact</p>
    <h1>联系我们</h1>
  </section>

  <section class="contact-layout">
    <div class="contact-copy">
      <h2>讲述你的拍摄计划。</h2>
      <p>无论是个人作品、品牌空间、活动纪实或长期影像合作，都可以从一段简短说明开始。</p>
      <a href="mailto:hello@liubai.photo">hello@liubai.photo</a>
    </div>
    <form class="contact-form" @submit.prevent="submitInquiry">
      <label>姓名<input v-model.trim="form.name" type="text" /></label>
      <label>联系方式<input v-model.trim="form.contact" type="text" /></label>
      <label>需求说明<textarea v-model.trim="form.message" rows="6" /></label>
      <p v-if="error" class="form-error">{{ error }}</p>
      <p v-if="notice" class="form-success">{{ notice }}</p>
      <button type="submit" :disabled="submitting">{{ submitting ? '提交中' : '提交咨询' }}</button>
    </form>
  </section>
</template>
