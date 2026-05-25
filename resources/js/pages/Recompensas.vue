<script setup lang="ts">
import RewardCard from '@/components/RewardCard.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import axios from 'axios';
import Alert from '@/components/ui/alert/Alert.vue';
import AlertTitle from '@/components/ui/alert/AlertTitle.vue';
import AlertDescription from '@/components/ui/alert/AlertDescription.vue';
const props = defineProps<{
    rewards: any[];
    userPoints: number;
    redemptions: any
}>();
import { usePage } from '@inertiajs/vue3';
const page = usePage();
const userName = page.props.auth.user.first_name;


const alert = ref<{
    show: boolean;
    ok: boolean;
    message: string;
}>({ show: false, ok: false, message: '' });

const currentPoints = ref(props.userPoints);

function showAlert(ok: boolean, message: string) {
    alert.value = { show: true, ok, message };
    // Se oculta solo después de 3 segundos
    setTimeout(() => { alert.value.show = false; }, 3000);
}

async function canjear(reward: any) {
    // Verificar puntos antes de llamar al backend
    if (currentPoints.value < reward.cost_points) {
        showAlert(false, `No tienes suficientes puntos. Necesitas ${reward.cost_points} y tienes ${currentPoints.value}.`);
        return;
    }

    try {
        const res = await axios.post(`/recompensas/${reward.id}/canjear`);
        if (res.data.ok) {
            currentPoints.value = res.data.userPoints;
            showAlert(true, `¡Canjeaste "${reward.name}" exitosamente!`);
        }
    } catch (error: any) {
        const message = error.response?.data?.message ?? 'Ocurrió un error al canjear.';
        showAlert(false, message);
    }
}


</script>

<template>
    <Head title="Publicaciones" />

    <section class="p-8">
      
           <div
            v-if="alert.show"
            class="fixed top-6 left-1/2 -translate-x-1/2 z-50 w-full max-w-sm transition-all">
            <Alert :variant="alert.ok ? 'default' : 'destructive'">
                <AlertTitle>{{ alert.ok ? '¡Éxito!' : 'Sin puntos suficientes' }}</AlertTitle>
                <AlertDescription>{{ alert.message }}</AlertDescription>
            </Alert>
        </div>

         <div class="relative w-full rounded-3xl overflow-hidden p-8 flex flex-col items-center justify-center text-white text-center"
            style="min-height: 180px; background: linear-gradient(135deg, #f97316, #f43f5e, #fb923c, #fbbf24);">

            <div class="absolute inset-0 opacity-60"
                style="background: radial-gradient(circle at 30% 50%, #fbbf24 0%, transparent 60%), radial-gradient(circle at 70% 50%, #f43f5e 0%, transparent 60%);">
            </div>

            <div class="relative z-10">
               <h1 class="text-3xl font-bold drop-shadow">
                      Hola, {{ userName }}
                </h1>
                <p class="mt-2 text-white/90 text-lg">
                    Mis puntos: <span class="font-bold">{{ userPoints }}</span>
                </p>
            </div>
        </div>

        <p class="min-w-0 truncate font-['Nunito_Sans'] text-[18px] font-bold text-[#442F2F] sm:text-[24px] m-5">¿En qué quieres gastar tus puntos hoy?</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
            <RewardCard
                v-for="reward in rewards"
                :key="reward.id"
                :name="reward.name"
                :cost-points="reward.cost_points"
                :image="reward.image"
                :type="reward.type"
                @click="canjear(reward)"
            />
        </div>
  
    </section>
</template>