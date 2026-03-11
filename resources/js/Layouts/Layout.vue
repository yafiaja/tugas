<template>
  <div class="app-layout">
    <Sidebar @menu-change="handleMenuChange" @toggle="handleToggle" />
    <div :class="['main-content', { collapsed: isCollapsed }]">
      <div class="top-header">
        <div class="breadcrumb-custom">
          <a href="#">Pegawai</a>
          <i class="fas fa-chevron-right" style="font-size:10px"></i>
          <span>{{ activeTitle }}</span>
        </div>
        <div class="user-info">
          <div class="year-selector">
            <span style="font-size:13px;color:#666">Tahun</span>
            <select><option>2023</option></select>
          </div>
          <div class="user-badge">MM</div>
          <span style="font-size:13px;color:#666">Hai, <strong>Admin</strong></span>
        </div>
      </div>
      <slot />
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import Sidebar from '@/Components/Sidebar.vue'

const activeTitle = ref('Daftar Pegawai')
const isCollapsed = ref(false)

const handleMenuChange = (newTitle) => {
  activeTitle.value = newTitle
}

const handleToggle = (collapsed) => {
  isCollapsed.value = collapsed
}
</script>

<style>
@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
@import url('https://fonts.googleapis.com/css2?family=Nunito:wght@700&family=Inter:wght@400;500;600&display=swap');
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Inter','Segoe UI',sans-serif;background:#f5f5f5}
.app-layout{display:flex;width:100vw;height:100vh;overflow:hidden}
.main-content{flex:1;margin-left:200px;min-height:100vh;transition:margin-left .3s;overflow-y:auto}
.main-content.collapsed{margin-left:70px}
.top-header{background:#fff;padding:16px 24px;border-bottom:1px solid #e0e0e0;display:flex;justify-content:space-between;align-items:center}
.breadcrumb-custom{display:flex;align-items:center;gap:8px;font-size:14px}
.breadcrumb-custom a{color:#0D47A1;text-decoration:none;font-weight:500}
.breadcrumb-custom span{color:#666}
.user-info{display:flex;align-items:center;gap:12px}
.year-selector{display:flex;align-items:center;gap:8px}
.year-selector select{padding:6px 12px;border:1px solid #ddd;border-radius:4px;font-size:13px}
.user-badge{background:#0D47A1;color:#fff;padding:6px 12px;border-radius:4px;font-size:12px;font-weight:600}
</style>