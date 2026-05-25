<script setup lang="ts">
defineProps<{
    name: string;
    costPoints: number;
    image: string | null;
    type: 'badge' | 'discount';
}>();
</script>

<template>
    <button type="button" class="flex items-center gap-3 w-full bg-[#FFF5C2] hover:brightness-95 transition rounded-full px-4 py-3 shadow-sm">

        <div class="h-11 w-11 shrink-0 rounded-full border-2 border-[#FF7608] overflow-hidden bg-white">
            <img
                v-if="image"
                :src="`/storage/${image}`"
                class="h-full w-full object-cover"
            />
            <div
                v-else
                class="h-full w-full flex items-center justify-center text-[#FF7608] text-lg"
            >
                {{ type === 'badge' ? '🏅' : '🎟️' }}
            </div>
        </div>

        <span class="font-bold text-[#FF7608] text-sm text-left leading-tight">
            {{ name }} x {{ costPoints }} puntos
        </span>
    </button>
</template>