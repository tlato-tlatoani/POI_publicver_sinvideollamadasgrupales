<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import ProfileCard from '@/components/Profile/ProfileCard.vue';
import ProfileCover from '@/components/Profile/ProfileCover.vue';
import ProfileSection from '@/components/Profile/ProfileSection.vue';
import ProfileSectionV2 from '@/components/Profile/ProfileSectionV2.vue';
import CardPublicacion from '@/components/CardPublicacion.vue'; //IMPORTAR EL COMPONENTE DE CARD

type User = {
    id: number;
    first_name: string;
    last_name: string;
    username: string;
    email: string;
    bio: string | null;
    profile_photo: string | null;
    cover_photo: string | null;
    total_points: number;
    location: string | null;

};

const props = defineProps<{
    user: User;
    userPosts: any[];
    redemptions?: any[];
}>();

const badges = computed(() =>
    props.redemptions
        ?.filter(r => r.reward.type === 'badge')
        .map(r => r.reward) ?? []
);

const discounts = computed(() =>
    props.redemptions
        ?.filter(r => r.reward.type === 'discount')
        .map(r => r.reward) ?? []
);


console.log('discounts:', discounts.value);

</script>

<template>
    <Head title="Perfil" />

    <section class="relative min-h-screen bg-[#FDF0D9]">
        <ProfileCover :cover-photo="user.cover_photo" />

        <div
            class="relative z-10 flex flex-col items-center gap-8 px-4 pb-16 md:px-[55px] md:pb-[140px] lg:flex-row lg:items-start lg:gap-[63px]"
        >
            <ProfileCard :user="user" />


            <!--insignias y descuentos implementado-->
            <main class="w-full flex-1 pt-0 lg:pt-[40px]">
                <ProfileSectionV2
                title="Tus insignias"
                 image-height="h-[30px] md:h-[50px]"
                 image-width="w-[30px] md:w-[50px]"
                :items="badges"
                />

                <ProfileSectionV2
                title="Tus descuentos"
                class="mt-8 md:mt-[50px]"
                 image-height="h-[30px] md:h-[50px]"
                 image-width="w-[30px] md:w-[50px]"
                :items="discounts"
                />
            </main>
        </div>

       <!--SECCION PERFIL agregada-->
        <div class="mx-4 mb-16 md:mx-[55px] md:mb-[140px]">
        
            <h2 class="text-[36px] font-bold text-[#FF7608]">
              Tus publicaciones
            </h2>

            <div class="h-px w-full bg-[#FF7608] m-5"></div>

            <p v-if="!userPosts.length">
                 <ProfileSection
                    title=""
                    class="mt-8 md:mt-[50px]"
                    image-height="h-[190px] md:h-[250px]"
                    image-width="w-[180px] md:w-[240px]"
                />
            </p>
            
            <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

                <CardPublicacion
                    v-for="post in userPosts"
                    :key="post.id"
                    :post="post"
                />
            </div>
        </div>
        
    </section>
</template>