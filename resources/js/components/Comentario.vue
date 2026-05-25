<script setup lang="ts">
type Comentario = {
    id: number;
    comment: string;
    created_at: string;
    user: {
        id: number;
        username: string;
        profile_photo: string | null;
       
    };

   user_rating?:number;
};

const props = defineProps<{
    comentario: Comentario;
}>();

function timeAgo(date: string): string {
    const diff = Math.floor((Date.now() - new Date(date).getTime()) / 1000);
    if (diff < 60) return 'ahora';
    if (diff < 3600) return `${Math.floor(diff / 60)}min`;
    if (diff < 86400) return `${Math.floor(diff / 3600)}h`;
    return `${Math.floor(diff / 86400)}d`;
}
</script>

<template>
    <div class="flex gap-3 py-3">
        
        <img
            v-if="comentario.user.profile_photo"
            :src="`/storage/${comentario.user.profile_photo}`"
            class="h-9 w-9 rounded-full object-cover shrink-0"
        />
        <div
            v-else
            class="h-9 w-9 rounded-full bg-[#FF7608] flex items-center justify-center text-white font-bold text-sm shrink-0"
        >
            {{ comentario.user.username.charAt(0).toUpperCase() }}
            
        </div>


        <div class="flex flex-col gap-1">
            <div class="flex items-center gap-2 flex-wrap">

            <span class="font-bold text-[#442F2F] text-sm">
                {{ comentario.user.username }}
            </span>

            <div
                v-if="comentario.user_rating"
                class="flex gap-0.5"
                
            >
    <svg
        v-for="n in 5"
        :key="n"
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 24 24"
        fill="currentColor"
        class="w-4 h-4"
        :class="n <= comentario.user_rating
            ? 'text-yellow-400'
            : 'text-gray-200'"
    >
        <path
            fill-rule="evenodd"
            d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.258 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354l-4.628 2.825c-.996.608-2.231-.289-1.96-1.425l1.258-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z"
            clip-rule="evenodd"
        />
    </svg>
               
            </div>

            <span class="text-xs text-gray-400">
                {{ timeAgo(comentario.created_at) }}
            </span>

        </div>
            <p class="text-sm text-gray-700 break-words">
                {{ comentario.comment }}
            </p>
        </div>
    </div>
</template>