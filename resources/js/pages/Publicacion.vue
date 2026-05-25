<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Comentario from '@/components/Comentario.vue';
import axios from 'axios';
import { ref } from 'vue';

interface Post {
  id: number;
  title: string;
  location?: string;
  description: string;
  available_from: string;
  available_to: string;
  opening_days: string[];
  photos: { id: number; url: string }[];
}

const props = defineProps<{
    post: any;
    avgRating: number;
    userRating: number | null;
  }>();

const days = ['L', 'M', 'X', 'J', 'V', 'S', 'D'];
const dayLabels: Record<string, string> = {
  L: 'Lun', M: 'Mar', X: 'Mié', J: 'Jue', V: 'Vie', S: 'Sáb', D: 'Dom',
};

function gridClass(count: number): string {
  return count === 1 ? 'grid-cols-1' : 'grid-cols-2';
}

function itemClass(count: string|number, index: number): string {
  return Number(count) === 3 && index === 2 ? 'col-span-2' : '';
}

function formatDuration(from: string, to: string): string | null {
  if (!from || !to) return null;
  const [sh, sm] = from.split(':').map(Number);
  const [eh, em] = to.split(':').map(Number);
  const mins = (eh * 60 + em) - (sh * 60 + sm);
  if (mins <= 0) return null;
  const h = Math.floor(mins / 60);
  const m = mins % 60;
  return h > 0 ? `${h}h${m > 0 ? ` ${m}min` : ''}` : `${m}min`;
}


const comentarios = ref(props.post.comments);
const nuevoComentario = ref('');

const rating = ref (props.userRating || 0);
const hoverRating = ref (0);
const avgRating = ref(props.avgRating|| 0);

async function enviarComentario() {

    if (!nuevoComentario.value.trim() && rating.value === 0) return;

    try {

        const res = await axios.post(
            `/publicaciones/${props.post.id}/comentarios`,
            {
                comment: nuevoComentario.value,
                rating: rating.value
            }
        );

        if (res.data.ok) {

            comentarios.value.unshift(res.data.comment);

            if (res.data.avgRating) {
                avgRating.value = res.data.avgRating;
            }

            nuevoComentario.value = '';
            rating.value = 0;
        }

    } 
    catch (error: any) {
        if (error.response?.status === 422) {
            alert(error.response.data.message);
            return;
        }

        console.error(error);
    }
}

</script>

<template>
  <Head :title="post.title"/>
  <section class="p-8">
    <main class="w-full max-w-2xl mx-auto flex flex-col gap-6 pb-32">

      <div class="bg-[#fff8ee] rounded-2xl p-5 shadow-md border border-[#f0dfc0]">

          <div class="flex items-center gap-3 mb-4 flex-wrap">
   

        <div class="flex flex-col flex-1 min-w-0">

          <div class="flex items-center gap-2">
          
            <h1 class="font-bold text-xl text-gray-800">{{ post.title }}</h1>
              
            <div class="flex items-center gap-1">
            
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#FF7608" class="w-4 h-4">
                <path
                  fill-rule="evenodd"
                  d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.258 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354l-4.628 2.825c-.996.608-2.231-.289-1.96-1.425l1.258-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z"
                  clip-rule="evenodd"
                />
              </svg>

              <span class="text-[#FF7608] font-bold text-sm">
                {{ Number(avgRating).toFixed(1) }}
              </span>

           </div>      

           <div class="flex flex-col flex-1 min-w-0">
            <span class="text-sm text-gray-500"> • Publicado por: 
              <span class="text-sm text-gray-500 font-medium">
                  {{ post.user?.username }}
              </span>
            </span>
          </div>

          </div>
        </div>
          <!-- AGREGAR LA LOCACION **
          <span
            v-if="post.location"
            class="inline-flex items-center gap-1.5 bg-[#FF7608] text-white text-xs font-semibold px-3 py-1.5 rounded-full whitespace-nowrap"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 16 16">
              <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
            </svg>
            <span class="max-w-[80px] truncate">{{ post.location }}</span>
          </span> -->

        </div>

        <div class="flex items-center gap-2 flex-wrap mb-3">
          <span class="text-xs text-gray-400 mr-1">Días</span>
          <span
            v-for="d in days"
            :key="d"
            :title="dayLabels[d]"
            :class="[
              'w-7 h-7 rounded-full text-xs font-semibold flex items-center justify-center',
              post.opening_days.includes(d)
                ? 'bg-[#FF7608] text-white shadow'
                : 'bg-white text-gray-300 border border-gray-200'
            ]"
          >{{ d }}</span>
        </div>

        <div class="flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 shrink-0" fill="currentColor" viewBox="0 0 16 16">
            <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"/>
            <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"/>
          </svg>
          <span class="text-xs text-gray-600 bg-white border border-gray-200 rounded-lg px-2 py-1">
            {{ post.available_from }}
          </span>
          <span class="text-gray-400 text-xs">—</span>
          <span class="text-xs text-gray-600 bg-white border border-gray-200 rounded-lg px-2 py-1">
            {{ post.available_to }}
          </span>
        </div>
      </div>

      <div class="bg-white rounded-2xl border border-dashed border-[#FF7608]/60 shadow-sm p-4">
        <p class="text-sm text-gray-700 whitespace-pre-line">{{ post.description }}</p>
      </div>

      <div
        v-if="post.photos.length > 0"
        class="relative w-full rounded-3xl overflow-hidden"
        style="min-height: 320px;"
      >
        <div :class="['grid gap-1 w-full rounded-3xl overflow-hidden', gridClass(post.photos.length)]">
          <div
            v-for="(photo, i) in post.photos"
            :key="photo.id"
            :class="['relative aspect-square overflow-hidden', itemClass(post.photos.length, Number(i))]"
            style="min-height: 160px;"
          >
            <img :src="photo.url" class="w-full h-full object-cover" />
          </div>
        </div>
      </div>

      <div
        v-else
        class="w-full h-80 bg-[#FF7608]/20 rounded-3xl flex items-center justify-center text-[#FF7608]/60 text-sm font-medium"
      >
        Sin fotos
      </div>

      </main>
</section>



  <!--SECCION DE COMENTARIOS-->
  <div class="w-full max-w-2xl mx-auto flex flex-col gap-6 pb-32">
    
    <div class="flex flex-col gap-2 mt-4">
      
      <!--RATING-->

      <div class="flex flex-col gap-3 mt-4">
        <div class="flex gap-1">
          <button v-for="n in 5" :key="n" type="button" @click="rating = n" @mouseenter="hoverRating = n" @mouseleave="hoverRating = 0" class="transition hover:scale-110">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              viewBox="0 0 24 24"
              fill="currentColor"
              class="w-7 h-7" :class="(hoverRating || rating) >= n ? 'text-yellow-400': 'text-gray-300'">
              <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.258 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354l-4.628 2.825c-.996.608-2.231-.289-1.96-1.425l1.258-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z"
                    clip-rule="evenodd"/>
            </svg>
          </button>
        </div>
      </div>


      <div class="flex" >
      <input v-model="nuevoComentario" type="text" placeholder="Escribe un comentario..." class="flex-1 px-4 py-2 text-sm bg-[#fff8ee] rounded-2xl shadow-md border-[#FF7608] m-1" @keydown.enter="enviarComentario"/>
      <button @click="enviarComentario" class="px-4 py-2 rounded-full bg-[#FF7608] text-white text-sm font-semibold hover:brightness-105 transition"> Enviar </button>
      </div>
    </div>
      

    <div class="flex flex-col divide-y divide-[#FF7608]">
          <Comentario
              v-for="c in comentarios"
              :key="c.id"
              :comentario="c"
          />
    </div>

  </div>
</template>