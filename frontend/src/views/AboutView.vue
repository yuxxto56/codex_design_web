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
  <section class="page-hero">
    <p>About</p>
    <h1>关于我们</h1>
  </section>

  <section class="about-layout">
    <img src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1400&q=85" alt="相机与胶片" />
    <div>
      <p>
        留白影像专注城市、人物、自然与商业空间摄影。我们用克制的构图、干净的色彩和稳定的叙事节奏，
        为作品保留呼吸，也为观看者留下进入画面的余地。
      </p>
      <div class="proof-grid">
        <span>8 年影像经验</span>
        <span>120+ 项目记录</span>
        <span>长期服务品牌与个人客户</span>
      </div>
    </div>
  </section>

  <section class="contact-layout about-contact">
    <div class="contact-copy">
      <p>Collaboration</p>
      <h2>讲述你的拍摄计划。</h2>
      <span>无论是个人作品、品牌空间、活动纪实或长期影像合作，都可以从一段简短说明开始。</span>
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
