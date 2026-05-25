<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import axios from 'axios';
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';

interface UploadedImage {
  id: number;
  url: string;
  file: File;
}
const images = ref<UploadedImage[]>([]);
const activityName = ref('');
const location = ref('');
const days = ['L', 'M', 'X', 'J', 'V', 'S', 'D']
const dayLabels: Record<string, string> = { L:'Lun', M:'Mar', X:'Mié', J:'Jue', V:'Vie', S:'Sáb', D:'Dom' }
const selectedDays = ref<string[]>([])
const description = ref('');
const timeStart = ref('')
const timeEnd = ref('')
const showSuccessMessage = ref(false);
let nextId = 0;

import{
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogDescription,
  DialogFooter,
  DialogClose
} from '@/components/ui/dialog'

const showConfirmDialog = ref(false);
const isLoading = ref(false);

function openConfirmDialog(){
  showConfirmDialog.value = true;
}

const mainFileInput = ref<HTMLInputElement | null>(null);
const extraFileInput = ref<HTMLInputElement | null>(null);

function handleImageUpload(event: Event) {
  const input = event.target as HTMLInputElement;
  if (!input.files) return;

  const files = Array.from(input.files);
  const remaining = 4 - images.value.length;
  const toAdd = files.slice(0, remaining);

  toAdd.forEach(file => {
    const url = URL.createObjectURL(file);
    images.value.push({ id: nextId++, url, file });
  });

  input.value = '';
}

function removeImage(id: number) {
  const idx = images.value.findIndex(img => img.id === id);
  if (idx !== -1) {
    URL.revokeObjectURL(images.value[idx].url);
    images.value.splice(idx, 1);
  }
}

function triggerMainUpload() {
  if (images.value.length >= 4) return;
  mainFileInput.value?.click();
}

function triggerExtraUpload() {
  if (images.value.length >= 4) return;
  extraFileInput.value?.click();
}


function gridClass(count: number): string {
  if (count === 1) return 'grid-cols-1';
  return 'grid-cols-2';
}

function itemClass(count: number, index: number): string {
  if (count === 3 && index === 2) return 'col-span-2';
  return '';
}

const duration = computed(() => {
  if (!timeStart.value || !timeEnd.value) return null
  const [sh, sm] = timeStart.value.split(':').map(Number)
  const [eh, em] = timeEnd.value.split(':').map(Number)
  const mins = (eh * 60 + em) - (sh * 60 + sm)
  if (mins <= 0) return null
  const h = Math.floor(mins / 60)
  const m = mins % 60
  return h > 0 ? `${h}h${m > 0 ? ` ${m}min` : ''}` : `${m}min`
})

function toggleDay(d: string) {
  const i = selectedDays.value.indexOf(d)
  i === -1 ? selectedDays.value.push(d) : selectedDays.value.splice(i, 1)
}


async function submitPost() {

    isLoading.value = true;

    const form = new FormData();

    form.append('title', activityName.value);
    form.append('description', description.value);
    form.append('available_from', timeStart.value);
    form.append('available_to', timeEnd.value);

    // opening_days 
    selectedDays.value.forEach(day => {
        form.append('opening_days[]', day);
    });

    // fotos
    images.value.forEach(img => {
        form.append('photos[]', img.file);
    });

    try {
        await axios.post('/publicaciones', form, {
            headers: { 'Content-Type': 'multipart/form-data' }
        });
        showConfirmDialog.value = false;
        
           showConfirmDialog.value = false;
        showSuccessMessage.value = true;

        setTimeout(() => {
            showSuccessMessage.value = false;

            router.visit('/dashboard'); 
        }, 2000);


    } catch (error: any) {
        console.error('Error al crear publicación:', error.response?.data);
    }
      finally {
          isLoading.value = false;
      }
}



</script>



<template>
    <Head title="Publicaciones" />

    <section class="p-8">
    
 
    <main class="w-full max-w-2xl mx-auto flex flex-col gap-6 pb-32">
 
    <div
      v-if="showSuccessMessage"
      class="fixed top-5 left-1/2 -translate-x-1/2 bg-green-100 text-green-700 px-4 py-2 rounded-lg shadow font-semibold z-50"
    >
      ¡Publicación creada correctamente!
    </div>

      <div class="bg-[#fff8ee] rounded-2xl p-5 shadow-md border border-[#f0dfc0]">
 

        <div class="flex items-center gap-3 mb-4 flex-wrap">
          <input
            v-model="activityName"
            type="text"
            placeholder="Actividad por hacer"
            class="font-bold text-xl text-gray-800 bg-transparent outline-none flex-1 min-w-0 placeholder:text-gray-400"
          />
 

          <label class="inline-flex items-center gap-1.5 bg-[#FF7608] text-white text-xs font-semibold px-3 py-1.5 rounded-full cursor-pointer hover:brightness-110 transition whitespace-nowrap">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
            </svg>
            <span v-if="!location">Lugar</span>
            <span v-else class="max-w-[80px] truncate">{{ location }}</span>
            <input v-model="location" type="text" class="sr-only" />
          </label>
        </div>

  <div class="flex items-center gap-2 flex-wrap">
    <span class="text-xs text-gray-400 mr-1">Días</span>
    <button
      v-for="d in days"
      :key="d"
      type="button"
      :title="dayLabels[d]"
      @click="toggleDay(d)"
      :class="[
        'w-7 h-7 rounded-full text-xs font-semibold transition',
        selectedDays.includes(d)
          ? 'bg-[#FF7608] text-white shadow'
          : 'bg-white text-gray-500 border border-gray-200 hover:border-[#FF7608] hover:text-[#FF7608]'
      ]"
    >{{ d }}</button>
  </div>


<div class="flex items-center gap-2">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 shrink-0" fill="currentColor" viewBox="0 0 16 16">
      <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"/>
      <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"/>
    </svg>

    <input
      v-model="timeStart"
      type="time"
      class="text-xs text-gray-600 bg-white border border-gray-200 rounded-lg px-2 py-1 outline-none focus:border-[#FF7608] cursor-pointer"
    />

    <span class="text-gray-400 text-xs">—</span>

      <input
        v-model="timeEnd"
        type="time"
        class="text-xs text-gray-600 bg-white border border-gray-200 rounded-lg px-2 py-1 outline-none focus:border-[#FF7608] cursor-pointer"
      />
  </div>
        </div>
      
 
  
      <div class="bg-white rounded-2xl border border-dashed border-[#FF7608]/60 shadow-sm">
        <textarea
          v-model="description"
          placeholder="Agregar descripción..."
          rows="4"
          class="w-full p-4 text-sm text-gray-700 bg-transparent rounded-2xl outline-none resize-none placeholder:text-gray-400"
        />
      </div>

    
      <div class="relative w-full rounded-3xl overflow-hidden" style="min-height: 320px;">
 

        <div
          v-if="images.length === 0"
          class="w-full h-80 bg-[#FF7608] rounded-3xl flex flex-col items-center justify-center cursor-pointer hover:brightness-105 transition"
          @click="triggerMainUpload"
        >
          <div class="flex flex-col items-center gap-2 text-white/90">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5V19a1 1 0 001 1h16a1 1 0 001-1v-2.5M12 3v13m0-13L8.5 6.5M12 3l3.5 3.5" />
            </svg>
            <span class="text-sm font-semibold tracking-wide">Subir foto</span>
          </div>
        </div>

        <div
          v-else
          :class="['grid gap-1 w-full rounded-3xl overflow-hidden', gridClass(images.length)]"
        >
          <div
            v-for="(img, i) in images"
            :key="img.id"
            :class="['relative group aspect-square overflow-hidden', itemClass(images.length, i)]"
            style="min-height: 160px;"
          >
            <img :src="img.url" class="w-full h-full object-cover" />
            <!-- Remove button -->
            <button
              class="absolute top-2 right-2 w-7 h-7 bg-black/50 hover:bg-black/70 text-white rounded-full text-xs flex items-center justify-center opacity-0 group-hover:opacity-100 transition"
              @click.stop="removeImage(img.id)"
            >✕</button>
          </div>
 
          <div
            v-if="images.length < 4"
            class="relative aspect-square bg-[#FF7608]/80 hover:bg-[#FF7608] transition cursor-pointer flex flex-col items-center justify-center text-white/90 gap-1"
            style="min-height: 160px;"
            @click="triggerExtraUpload"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span class="text-xs font-semibold">Subir foto</span>
            <span class="text-[10px] opacity-70">{{ images.length }}/4</span>
          </div>
        </div>
      </div>
 

      <input ref="mainFileInput"  type="file" accept="image/*" multiple class="hidden" @change="handleImageUpload" />
      <input ref="extraFileInput" type="file" accept="image/*" multiple class="hidden" @change="handleImageUpload" />

      <div class="fixed bottom-0 left-0 right-0 flex justify-center gap-4 p-5 bg-[#f5ead7]/80 backdrop-blur border-t border-[#e8d5b0]">
        <button class="px-6 py-2.5 rounded-full bg-[#e05a4e] text-white font-semibold text-sm hover:brightness-105 transition shadow">
          Cancelar
        </button>
        <button @click="openConfirmDialog"class="px-6 py-2.5 rounded-full bg-[#FF7608] text-white font-semibold text-sm hover:brightness-105 transition shadow">
          Subir actividad
        </button>
      </div>

      <Dialog :open="showConfirmDialog" @update:open="showConfirmDialog = $event">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>¿Publicar actividad?</DialogTitle>
                    <DialogDescription>
                        Tu actividad será visible para todos los usuarios.
                    </DialogDescription>
                </DialogHeader>

                <DialogFooter>
                    <DialogClose as-child>
                        <button class="px-5 py-2 rounded-full border border-gray-300 text-sm font-semibold hover:bg-gray-100 transition">
                            Cancelar
                        </button>
                    </DialogClose>

                    <button
                        @click="submitPost"
                        :disabled="isLoading"
                        class="px-5 py-2 rounded-full bg-[#FF7608] text-white text-sm font-semibold hover:brightness-105 transition disabled:opacity-50"
                    >
                        {{ isLoading ? 'Publicando...' : 'Confirmar' }}
                    </button>
                </DialogFooter>
            </DialogContent>
        </Dialog>

    </main>
  </section>


  
</template>