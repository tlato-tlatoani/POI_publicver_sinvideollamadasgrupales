<script setup lang="ts">
defineProps<{
    title: string;
    imageHeight?: string;
    imageWidth?: string;
    items?: {
        id: number;
        name: string;
        image: string | null;
        type: 'badge' | 'discount';
        discount_value?: number | null;
    }[];
}>();


</script>

<template>
    <section class="flex w-full flex-col items-center gap-[40px]">
        <div class="flex w-full flex-col gap-[25px]">
            <h2 class="text-[36px] font-bold text-[#FF7608]">
                {{ title }}
            </h2>
            <div class="h-px w-full bg-[#FF7608]"></div>
        </div>

     
        <div v-if="items && items.length > 0" class="flex w-full flex-wrap gap-4">

            <div
                v-for="item in items"
                :key="item.id"
                class="flex flex-col items-center gap-2"
            >
              
                <img
                    v-if="item.image"
                    :src="`/storage/${item.image}`"
                    :class="[imageHeight ?? 'h-[50px]', imageWidth ?? 'w-[50px]', 'object-cover rounded-full border-2 border-[#FF7608]']"
                />
                <div
                    v-else
                    :class="[imageHeight ?? 'h-[50px]', imageWidth ?? 'w-[50px]', 'rounded-full bg-[#FF7608]/20 flex items-center justify-center text-3xl']"
                >
                    {{ item.type === 'badge' ? '🏅' : '🎟️' }}
                </div>

          
                <p v-if="item.type === 'discount'" class="text-center text-sm font-bold text-[#442F2F]">
                    {{ item.name }}
                </p>
            </div>
        </div>


        <div v-else class="flex w-[320px] flex-col items-center gap-[12px]">
            <img
                src="/images/nofound2.png"
                :class="[imageHeight ?? 'h-[250px]', imageWidth ?? 'w-[240px]']"
            />
            <p class="text-center text-[22px] font-bold text-[#B4C5BD]">
                ¡No hay información que mostrar!
            </p>
        </div>
    </section>
</template>