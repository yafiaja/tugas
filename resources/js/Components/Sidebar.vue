<template>
  <div :class="['sidebar', { collapsed: isCollapsed }]" id="sidebar">
    <div class="sidebar-header">
      <div class="header-left">
        <div class="logo">
          <img :src="logoUrl" alt="Logo" style="width:100%;height:100%;object-fit:contain">
        </div>
        <div class="sidebar-title">BKSDM KABUPATEN BULUKUMBA</div>
      </div>
      <button class="toggle-sidebar-btn" @click="toggleSidebar">
        <i :class="isCollapsed ? 'fas fa-angle-double-right' : 'fas fa-angle-double-left'"></i>
      </button>
    </div>
    <div class="menu">
      <div v-for="item in menuItems" :key="item.id" class="menu-block">
        <div :class="['menu-item', { active: activeMenu === item.id, expanded: expandedMenus.includes(item.id) }]" @click="handleMenuClick(item)">
          <i :class="item.icon"></i>
          <span>{{ item.label }}</span>
          <i v-if="item.hasArrow" class="fas fa-chevron-right arrow"></i>
        </div>
        <div v-if="item.children" :class="['submenu', { show: expandedMenus.includes(item.id) && !isCollapsed }]">
          <div v-for="sub in item.children" :key="sub" :class="['submenu-item', { active: activeSubmenu === sub }]" @click="handleSubmenuClick(sub, item.id)">{{ sub }}</div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const logoUrl = window.location.origin + '/images/logo-bkpsdm.png'

const isCollapsed = ref(false)
const activeMenu = ref('pegawai')
const activeSubmenu = ref('Daftar Pegawai')
const expandedMenus = ref(['pegawai'])
const emit = defineEmits(['menu-change', 'toggle'])

const menuItems = [
  { id: 'dashboard', label: 'Dashboard', icon: 'fas fa-chart-line', hasArrow: false },
  { id: 'pegawai', label: 'Pegawai', icon: 'fas fa-user-tie', hasArrow: true, children: ['Daftar Pegawai', 'Verifikasi', 'Pegawai Masuk', 'Pegawai Keluar', 'Pensiun'] },
  { id: 'jabatan', label: 'Jabatan', icon: 'fas fa-sitemap', hasArrow: true },
  { id: 'kehadiran', label: 'Kehadiran', icon: 'fas fa-calendar-check', hasArrow: false },
  { id: 'hari-libur', label: 'Hari Libur', icon: 'fas fa-calendar-alt', hasArrow: false },
  { id: 'laporan', label: 'Laporan', icon: 'fas fa-file-alt', hasArrow: true },
  { id: 'layanan', label: 'Layanan', icon: 'fas fa-cog', hasArrow: true },
  { id: 'master-aktifitas', label: 'Master Aktifitas', icon: 'fas fa-tasks', hasArrow: true },
  { id: 'master-jabatan', label: 'Master Jabatan', icon: 'fas fa-briefcase', hasArrow: true },
  { id: 'master-data', label: 'Master Data', icon: 'fas fa-database', hasArrow: true },
  { id: 'perangkat-daerah', label: 'Perangkat Daerah', icon: 'fas fa-map-marked-alt', hasArrow: true },
  { id: 'profil-kepala', label: 'Profil Kepala Daerah', icon: 'fas fa-user-shield', hasArrow: false },
  { id: 'pengumuman', label: 'Pengumuman', icon: 'fas fa-bullhorn', hasArrow: false },
  { id: 'user', label: 'User', icon: 'fas fa-users', hasArrow: false },
  { id: 'admin', label: 'Admin', icon: 'fas fa-user-cog', hasArrow: false },
]

const toggleSidebar = () => {
  isCollapsed.value = !isCollapsed.value
  emit('toggle', isCollapsed.value)
}

const handleMenuClick = (item) => {
  activeMenu.value = item.id
  if (item.children) {
    if (expandedMenus.value.includes(item.id)) {
      expandedMenus.value = expandedMenus.value.filter(id => id !== item.id)
    } else {
      expandedMenus.value.push(item.id)
    }
  } else {
    expandedMenus.value = []
    activeSubmenu.value = ''
    emit('menu-change', item.label)
  }
}

const handleSubmenuClick = (sub, parentId) => {
  activeSubmenu.value = sub
  activeMenu.value = parentId
  emit('menu-change', sub)
}
</script>

<style scoped>
.sidebar{min-height:100vh;width:200px;background:#0D47A1;color:#fff;position:fixed;left:0;top:0;transition:all .3s;z-index:1000}
.sidebar-header{padding:20px 16px;position:relative}
.header-left{display:flex;flex-direction:column;gap:10px}
.logo{width:35px;height:35px}
.sidebar-title{font-family:'Nunito',sans-serif;font-size:10px;font-weight:700;line-height:120%;text-transform:uppercase}
.toggle-sidebar-btn{position:absolute;right:16px;top:20px;width:28px;height:28px;background:transparent;border:none;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center}
.menu{padding:8px 0;overflow-y:auto;height:calc(100vh - 120px)}
.menu-item{padding:12px 16px;display:flex;align-items:center;gap:12px;cursor:pointer;transition:.2s;color:rgba(255,255,255,.95);font-size:13px;font-weight:500}
.menu-item:hover{background:rgba(255,255,255,.08)}
.menu-item.active{background:rgba(255,255,255,.15)}
.menu-item.active i:first-child{color:#fbbf24}
.menu-item i:first-child{width:16px;font-size:14px;text-align:center}
.menu-item .arrow{margin-left:auto;font-size:10px;transition:transform .2s}
.menu-item.expanded .arrow{transform:rotate(90deg)}
.submenu{max-height:0;overflow:hidden;transition:max-height .3s ease-in-out;background:rgba(0,0,0,.1)}
.submenu.show{max-height:500px;margin-top:4px}
.submenu-item{padding:10px 16px 10px 44px;font-size:12px;color:rgba(255,255,255,.9);cursor:pointer;display:flex;align-items:center}
.submenu-item:hover{background:rgba(255,255,255,.05)}
.submenu-item.active{color:#fbbf24}
.submenu-item::before{content:"•";font-size:16px;margin-right:8px}
.sidebar.collapsed{width:70px}
.sidebar.collapsed .sidebar-title,.sidebar.collapsed .logo,.sidebar.collapsed .menu-item span,.sidebar.collapsed .menu-item .arrow,.sidebar.collapsed .submenu{display:none}
.sidebar.collapsed .menu-item{justify-content:center}
.menu::-webkit-scrollbar{width:5px}
.menu::-webkit-scrollbar-thumb{background:rgba(255,255,255,.2);border-radius:3px}
</style>