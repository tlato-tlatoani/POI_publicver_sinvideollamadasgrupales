<script setup lang="ts">
import { ref, onMounted } from 'vue';
import axios from 'axios';
import TaskOptionsModal from '@/components/Modals/TaskOptionsModal.vue';

const emit = defineEmits<{
    (e: 'back'): void;
}>();

const props = defineProps<{ conversationId: number }>();
const showSuccessMessage = ref(false);



type GroupTask = {
    id: number;
    description: string;
    type: string;
    required_amount: number;
    points: number;
    progress: number;
    completed_at: string | null;
    claimed_at: string | null;
};

const showTaskModal = ref(false);
const tasks = ref<GroupTask[]>([]);

//Cargar tareas
async function cargarTareas() {
    const res = await axios.get(`/chats/${props.conversationId}/tasks`);
    tasks.value = res.data;
}

onMounted(cargarTareas);

async function toggleTask(taskId: number) {
    const task = tasks.value.find((item) => item.id === taskId);

   if (!task) return;

   const res = await axios.post(`/group-tasks/${taskId}/complete`);

   if (res.data.ok){
    task.progress = res.data.progress;
    if (res.data.completed) {
        task.completed_at = new Date().toISOString();
    }
   }
}

function goBack() {
    emit('back');
}

async function handleTaskCreated() {
    await cargarTareas();

    showTaskModal.value = false;
    showSuccessMessage.value = true;

    setTimeout(() => {
        showSuccessMessage.value = false;
    }, 2000);
}

</script>

<template>
    <div class="relative flex h-full w-full flex-col items-center px-[28px] py-[38px]">
        <div class="w-full max-w-[420px]">
            <!-- Header -->
            <div class="flex w-full items-center justify-between">
                <h2 class="text-[20px] font-bold text-[#FF7608]">
                    Tareas grupales
                </h2>


                <button type="button" @click="goBack">
                    <img
                        src="/icons/Chevron left.svg"
                        alt="Volver"
                        class="h-[25px] w-[25px]"
                    />
                </button>
            </div>

            <!-- Botón añadir tarea -->
            <button
                type="button"
                @click="showTaskModal = true"
                class="mt-[32px] flex items-center gap-[13px] whitespace-nowrap transition hover:opacity-80"
            >
                <img
                    src="/icons/Plus circle2.svg"
                    alt="Añadir tarea"
                    class="h-[30px] w-[30px] shrink-0"
                />

                <span class="text-left font-['Nunito_Sans'] text-[20px] font-bold text-[#442F2F]">
                    Añadir nueva tarea
                </span>
            </button>

            <!-- LISTA DE TAREAS -->
            <div
                v-if="tasks.length > 0"
                class="mt-[28px] flex w-full flex-col items-start gap-[28px]"
            >
            <!--mensaje de tarea agregada-->
                <div
                    v-if="showSuccessMessage"
                    class="mt-4 rounded bg-green-100 p-2 text-green-700 font-bold"
                >
                    Tarea agregada correctamente 
                </div>
                <button
                    v-for="task in tasks"
                    :key="task.id"
                    type="button"
                    class="flex w-full items-start gap-[13px] text-left"
                    @click="toggleTask(task.id)"
                >
                    <img
                        :src="task.completed_at ? '/icons/Check circle.svg' : '/icons/Circle.svg'"
                        alt="Estado tarea"
                        class="h-[33px] w-[33px] shrink-0"
                    />

                    <span class="min-w-0 flex-1 break-words font-['Nunito_Sans'] text-[20px] font-bold text-[#EBC119]">
                        {{ task.description }}
                    </span>
                </button>
            </div>

            <!-- ESTADO VACÍO -->
            <div
                v-else
                class="mt-[160px] flex w-full flex-col items-center gap-[17px]"
            >
                <img
                    src="/images/nofound2.png"
                    class="h-[147px] w-[223px] object-contain"
                />

                <p class="w-[224px] text-center text-[20px] font-bold text-[#B4C5BD]">
                    ¡No hay información que mostrar!
                </p>
            </div>
        </div>

        <TaskOptionsModal
            v-if="showTaskModal"
            :conversation-id="conversationId"
            @close="showTaskModal = false"
            @task-created="handleTaskCreated"
        />
    </div>
</template>

<style scoped>
.fade-enter-active, .fade-leave-active {
    transition: opacity 0.3s ease;
}
.fade-enter-from, .fade-leave-to {
    opacity: 0;
}
</style>