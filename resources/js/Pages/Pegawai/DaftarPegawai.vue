<template>
  <div class="content-area">
    <div class="action-buttons">
      <button class="btn-custom btn-primary-custom"><i class="fas fa-plus"></i>Tambah Data</button>
      <button class="btn-custom btn-success"><i class="fas fa-file-excel"></i>Export Excel</button>
      <button class="btn-custom btn-danger"><i class="fas fa-print"></i>Cetak Laporan</button>
    </div>
    <div class="table-controls">
      <div class="table-controls-left">
        <label>Tampilkan</label>
        <select v-model="perPage" @change="fetchPegawai">
          <option value="10">10</option><option value="25">25</option><option value="50">50</option>
        </select>
        <span style="font-size:13px;color:#666">Data</span>
      </div>
      <div style="display:flex;align-items:center;gap:12px">
        <button class="btn-filter" @click="toggleShowHidden">
          <i :class="showHidden ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
          {{ showHidden ? 'Sembunyikan' : 'Tampilkan Tersembunyi' }}
        </button>
        <button class="btn-filter"><i class="fas fa-filter"></i>FILTER</button>
        <div class="search-box">
          <i class="fas fa-search"></i>
          <input type="text" v-model="search" @input="fetchPegawai" placeholder="Typing...">
        </div>
      </div>
    </div>
    <div class="data-table">
      <div v-if="loading" style="text-align:center;padding:40px;color:#999">
        <i class="fas fa-spinner fa-spin" style="font-size:24px"></i><p>Memuat data...</p>
      </div>
      <table v-else>
        <thead>
          <tr><th>No</th><th>NIP</th><th>Nama</th><th>Jabatan</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          <tr v-for="(p, index) in pegawai" :key="p.id" :class="{ 'row-hidden': p.is_hidden }">
            <td>{{ (currentPage - 1) * Number(perPage) + index + 1 }}</td>
            <td>{{ p.nip }}</td><td>{{ p.nama }}</td><td>{{ p.jabatan }}</td>
            <td>
              <span :class="['status-badge', getStatusClass(p.status)]">{{ p.status }}</span>
              <span v-if="p.is_hidden" class="badge-hidden">Tersembunyi</span>
            </td>
            <td>
              <div class="action-icons">
                <div class="action-icon edit" @click="openEdit(p)"><i class="fas fa-edit"></i></div>
                <div class="action-icon delete" @click="openDelete(p)"><i class="fas fa-trash"></i></div>
                <div class="action-icon view" @click="toggleHide(p)">
                  <i :class="p.is_hidden ? 'fas fa-eye' : 'fas fa-eye-slash'"></i>
                </div>
              </div>
            </td>
          </tr>
          <tr v-if="pegawai.length === 0">
            <td colspan="6" style="text-align:center;color:#999;padding:32px">Tidak ada data</td>
          </tr>
        </tbody>
      </table>
      <div class="pagination" v-if="!loading">
        <button @click="changePage(currentPage-1)" :disabled="currentPage===1"><i class="fas fa-chevron-left"></i></button>
        <button v-for="p in totalPages" :key="p" :class="{active:p===currentPage}" @click="changePage(p)">{{ p }}</button>
        <button @click="changePage(currentPage+1)" :disabled="currentPage===totalPages"><i class="fas fa-chevron-right"></i></button>
      </div>
      <div class="footer-info">Menampilkan {{ from }}-{{ to }} dari {{ total }} Data</div>
    </div>

    <!-- MODAL EDIT -->
    <div v-if="showEditModal" class="modal-overlay" @click.self="showEditModal=false">
      <div class="modal-box">
        <div class="modal-header">
          <h3><i class="fas fa-edit"></i> Edit Data Pegawai</h3>
          <button class="modal-close" @click="showEditModal=false"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
          <div class="form-group"><label>NIP</label><input type="text" v-model="editForm.nip" class="form-control"></div>
          <div class="form-group"><label>Nama</label><input type="text" v-model="editForm.nama" class="form-control"></div>
          <div class="form-group"><label>Jabatan</label><input type="text" v-model="editForm.jabatan" class="form-control"></div>
          <div class="form-group">
            <label>Status</label>
            <select v-model="editForm.status" class="form-control">
              <option>Aktif</option><option>Pensiun</option><option>Pindah</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn-modal btn-cancel" @click="showEditModal=false"><i class="fas fa-times"></i> Batal</button>
          <button class="btn-modal btn-save" @click="saveEdit" :disabled="saving">
            <i :class="saving?'fas fa-spinner fa-spin':'fas fa-save'"></i> Simpan
          </button>
        </div>
      </div>
    </div>

    <!-- MODAL HAPUS -->
    <div v-if="showDeleteModal" class="modal-overlay" @click.self="showDeleteModal=false">
      <div class="modal-box modal-sm">
        <div class="modal-header danger">
          <h3><i class="fas fa-exclamation-triangle"></i> Hapus Data</h3>
          <button class="modal-close" @click="showDeleteModal=false"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body" style="text-align:center;padding:32px 24px">
          <div class="delete-icon-wrap"><i class="fas fa-trash-alt"></i></div>
          <p style="font-size:15px;color:#333;margin:16px 0 8px;font-weight:600">Yakin ingin menghapus?</p>
          <p style="font-size:13px;color:#666"><strong>{{ selectedPegawai?.nama }}</strong> akan dihapus permanen.</p>
        </div>
        <div class="modal-footer">
          <button class="btn-modal btn-cancel" @click="showDeleteModal=false"><i class="fas fa-times"></i> Batal</button>
          <button class="btn-modal btn-delete" @click="confirmDelete" :disabled="saving">
            <i :class="saving?'fas fa-spinner fa-spin':'fas fa-trash'"></i> Hapus
          </button>
        </div>
      </div>
    </div>

    <!-- TOAST -->
    <transition name="toast">
      <div v-if="toast.show" :class="['toast-notif',`toast-${toast.type}`]">
        <i :class="toast.icon"></i> {{ toast.message }}
      </div>
    </transition>
  </div>
</template>

<script setup>
import Layout from '@/Layouts/Layout.vue'
defineOptions({ layout: Layout })
import { ref, onMounted } from 'vue'

const pegawai=ref([]),loading=ref(true),saving=ref(false),search=ref(''),perPage=ref(10)
const currentPage=ref(1),totalPages=ref(1),total=ref(0),from=ref(0),to=ref(0),showHidden=ref(false)
const showEditModal=ref(false),showDeleteModal=ref(false),selectedPegawai=ref(null),editForm=ref({})
const toast=ref({show:false,message:'',type:'success',icon:''})
const BASE_URL='/api'

async function fetchPegawai(){
  loading.value=true
  try{
    const params=new URLSearchParams({search:search.value,per_page:perPage.value,page:currentPage.value,show_hidden:showHidden.value?1:0})
    const res=await fetch(`${BASE_URL}/pegawai?${params}`)
    const json=await res.json()
    pegawai.value=json.data.data;totalPages.value=json.data.last_page
    total.value=json.data.total;from.value=json.data.from??0;to.value=json.data.to??0
  }catch(e){showToast('Gagal memuat data!','danger','fas fa-times-circle')}
  finally{loading.value=false}
}
function changePage(p){if(p<1||p>totalPages.value)return;currentPage.value=p;fetchPegawai()}
function toggleShowHidden(){showHidden.value=!showHidden.value;fetchPegawai()}
function openEdit(p){selectedPegawai.value=p;editForm.value={...p};showEditModal.value=true}
async function saveEdit(){
  saving.value=true
  try{
    const res=await fetch(`${BASE_URL}/pegawai/${editForm.value.id}`,{method:'PUT',headers:{'Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify(editForm.value)})
    const json=await res.json()
    if(json.success){showEditModal.value=false;fetchPegawai();showToast('Data berhasil diperbarui!','success','fas fa-check-circle')}
  }catch(e){showToast('Terjadi kesalahan!','danger','fas fa-times-circle')}
  finally{saving.value=false}
}
function openDelete(p){selectedPegawai.value=p;showDeleteModal.value=true}
async function confirmDelete(){
  saving.value=true
  try{
    const res=await fetch(`${BASE_URL}/pegawai/${selectedPegawai.value.id}`,{method:'DELETE',headers:{'Accept':'application/json'}})
    const json=await res.json()
    if(json.success){showDeleteModal.value=false;fetchPegawai();showToast('Data berhasil dihapus!','danger','fas fa-trash-alt')}
  }catch(e){showToast('Terjadi kesalahan!','danger','fas fa-times-circle')}
  finally{saving.value=false}
}
async function toggleHide(p){
  try{
    const res=await fetch(`${BASE_URL}/pegawai/${p.id}/toggle-hidden`,{method:'PATCH',headers:{'Accept':'application/json'}})
    const json=await res.json()
    if(json.success){fetchPegawai();showToast(json.message,json.is_hidden?'warning':'success',json.is_hidden?'fas fa-eye-slash':'fas fa-eye')}
  }catch(e){showToast('Terjadi kesalahan!','danger','fas fa-times-circle')}
}
function getStatusClass(s){return{Aktif:'status-aktif',Pensiun:'status-pensiun',Pindah:'status-pindah'}[s]??'status-aktif'}
function showToast(message,type,icon){toast.value={show:true,message,type,icon};setTimeout(()=>{toast.value.show=false},3000)}
onMounted(fetchPegawai)
</script>

<style scoped>
.content-area{padding:24px}.action-buttons{display:flex;gap:12px;margin-bottom:20px}
.btn-custom{padding:10px 20px;border:none;border-radius:4px;font-size:13px;font-weight:500;cursor:pointer;display:flex;align-items:center;gap:8px;transition:.2s}.btn-custom:hover{opacity:.85}
.btn-primary-custom{background:#0D47A1;color:#fff}.btn-success{background:#28a745;color:#fff}.btn-danger{background:#dc3545;color:#fff}
.table-controls{background:#fff;padding:16px;border-radius:4px;margin-bottom:16px;display:flex;justify-content:space-between;align-items:center}
.table-controls-left{display:flex;align-items:center;gap:12px}.table-controls-left select{padding:6px 12px;border:1px solid #ddd;border-radius:4px;font-size:13px}
.search-box{position:relative}.search-box input{padding:8px 12px 8px 36px;border:1px solid #ddd;border-radius:4px;font-size:13px;width:250px}
.search-box i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#999}
.btn-filter{background:#0D47A1;color:#fff;padding:8px 20px;border:none;border-radius:4px;font-size:13px;cursor:pointer;display:flex;align-items:center;gap:6px}.btn-filter:hover{opacity:.85}
.data-table{background:#fff;border-radius:4px;overflow:hidden}table{width:100%;border-collapse:collapse}thead{background:#f8f9fa}
th{padding:12px 16px;text-align:left;font-size:13px;font-weight:600;color:#333;border-bottom:2px solid #e0e0e0}
td{padding:12px 16px;font-size:13px;color:#555;border-bottom:1px solid #f0f0f0}.row-hidden{background:#fafafa;opacity:.6}
.status-badge{padding:4px 12px;border-radius:12px;font-size:11px;font-weight:600;display:inline-block}
.status-aktif{background:#d4edda;color:#155724}.status-pensiun{background:#f8d7da;color:#721c24}.status-pindah{background:#fff3cd;color:#856404}
.badge-hidden{margin-left:6px;padding:3px 8px;border-radius:10px;font-size:10px;background:#e2e3e5;color:#6c757d;font-weight:600}
.action-icons{display:flex;gap:6px}.action-icon{width:32px;height:32px;border-radius:4px;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:.15s}.action-icon:hover{transform:scale(1.1)}
.action-icon.edit{background:#0D47A1;color:#fff}.action-icon.delete{background:#dc3545;color:#fff}.action-icon.view{background:#6c757d;color:#fff}
.pagination{display:flex;justify-content:center;gap:8px;padding:20px}.pagination button{padding:6px 12px;border:1px solid #ddd;background:#fff;border-radius:4px;cursor:pointer;transition:.15s}
.pagination button:hover{background:#e9ecef}.pagination button.active{background:#0D47A1;color:#fff;border-color:#0D47A1}.pagination button:disabled{opacity:.4;cursor:not-allowed}
.footer-info{padding:16px;font-size:12px;color:#666}
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;z-index:1000}
.modal-box{background:#fff;border-radius:8px;width:480px;max-width:95vw;box-shadow:0 20px 60px rgba(0,0,0,.2);overflow:hidden}.modal-sm{width:380px}
.modal-header{padding:18px 20px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #eee;background:#0D47A1;color:#fff}
.modal-header.danger{background:#dc3545}.modal-header h3{margin:0;font-size:15px;display:flex;align-items:center;gap:8px}
.modal-close{background:none;border:none;color:#fff;cursor:pointer;font-size:16px;opacity:.8}.modal-close:hover{opacity:1}
.modal-body{padding:20px}.modal-footer{padding:16px 20px;display:flex;justify-content:flex-end;gap:10px;border-top:1px solid #eee;background:#f8f9fa}
.form-group{margin-bottom:16px}.form-group label{display:block;font-size:13px;font-weight:600;color:#444;margin-bottom:6px}
.form-control{width:100%;padding:9px 12px;border:1px solid #ddd;border-radius:4px;font-size:13px;box-sizing:border-box;transition:border .2s}
.form-control:focus{outline:none;border-color:#0D47A1;box-shadow:0 0 0 3px rgba(13,71,161,.1)}
.btn-modal{padding:9px 20px;border:none;border-radius:4px;font-size:13px;font-weight:500;cursor:pointer;display:flex;align-items:center;gap:6px;transition:.15s}
.btn-cancel{background:#f0f0f0;color:#555}.btn-cancel:hover{background:#e0e0e0}.btn-save{background:#0D47A1;color:#fff}.btn-save:hover{background:#0b3d8a}
.btn-delete{background:#dc3545;color:#fff}.btn-delete:hover{background:#c82333}
.delete-icon-wrap{width:64px;height:64px;border-radius:50%;background:#fde8ea;display:flex;align-items:center;justify-content:center;margin:0 auto;font-size:28px;color:#dc3545}
.toast-notif{position:fixed;bottom:28px;right:28px;padding:14px 20px;border-radius:6px;font-size:13px;font-weight:500;z-index:2000;display:flex;align-items:center;gap:10px;box-shadow:0 8px 24px rgba(0,0,0,.15);color:#fff}
.toast-success{background:#28a745}.toast-danger{background:#dc3545}.toast-warning{background:#fd7e14}
.toast-enter-active,.toast-leave-active{transition:all .3s ease}.toast-enter-from,.toast-leave-to{opacity:0;transform:translateY(16px)}
</style>
```

---

Jangan lupa copy logo:
```
D:\pekael\tugas\vue.js\src\assets\logo-bkpsdm.png
→ D:\pekael\tugas\example-app\public\images\logo-bkpsdm.png