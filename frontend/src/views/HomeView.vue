<script setup lang="ts">
const heroImage = 'https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?auto=format&fit=crop&w=1800&q=85'
</script>

<template>
  <section class="hero-section">
    <img :src="heroImage" alt="摄影师在山间捕捉晨光" class="hero-image" />
    <div class="hero-copy">
      <p>中文摄影作品集</p>
      <h1>把光留在最安静的瞬间。</h1>
      <RouterLink class="primary-link" to="/photos">浏览作品</RouterLink>
    </div>
  </section>

  <section class="content-band">
    <div class="section-heading">
      <p>Selected Works</p>
      <h2>以留白、秩序与真实情绪组织影像。</h2>
    </div>
    <div class="feature-grid">
      <article>
        <span>01</span>
        <h3>城市与建筑</h3>
        <p>用干净的线条与低饱和色彩，记录空间被光塑形的时刻。</p>
      </article>
      <article>
        <span>02</span>
        <h3>人像与纪实</h3>
        <p>克制地靠近人物，让表情和环境自然讲述故事。</p>
      </article>
      <article>
        <span>03</span>
        <h3>自然与旅行</h3>
        <p>在辽阔景观中保留呼吸感，让画面拥有缓慢的时间。</p>
      </article>
    </div>
  </section>
</template>
