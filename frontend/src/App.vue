<template>
  <div class="site-shell">
    <header class="site-header">
      <RouterLink class="brand" to="/" aria-label="留白影像首页">
        <img class="brand-logo" src="/logo-liubai.png" alt="留白影像" />
      </RouterLink>
      <nav class="nav-shell" aria-label="主导航">
        <RouterLink to="/">首页</RouterLink>
        <RouterLink to="/photos">作品</RouterLink>
        <RouterLink to="/news">新闻资讯</RouterLink>
        <RouterLink to="/about">关于我们</RouterLink>
      </nav>
    </header>

    <main>
      <RouterView />
    </main>

    <footer class="site-footer">
      <span>留白影像</span>
      <span>以克制的构图，收藏真实的光。</span>
    </footer>
  </div>
</template>
