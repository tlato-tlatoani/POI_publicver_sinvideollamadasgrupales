<script setup lang="ts">

const props = defineProps<{
  post: any
}>()

function averageRating(ratings: any[]) {

  if (!ratings?.length) return '0.0'

  const total = ratings.reduce(
    (sum, r) => sum + r.rating,
    0
  )

  return (total / ratings.length).toFixed(1)
}

</script>

<template>

  <a
    :href="`/publicaciones/${post.id}`"
    class="bg-[#FDF0D9] rounded-[2rem] shadow-sm p-5 max-w-sm flex flex-col gap-4 transition-transform duration-300 hover:scale-105 cursor-pointer"
  >


    <img
      v-if="post.photos?.length"
      :src="post.photos[0].url"
      :alt="post.title"
      class="w-full h-48 object-cover rounded-[1.5rem]"
    />

    <div
      v-else
      class="w-full h-48 rounded-[1.5rem] bg-[#FF7608]/10 flex items-center justify-center text-[#FF7608]"
    >
      Sin imagen
    </div>


    <div class="flex flex-col gap-2.5">


      <div class="flex items-center gap-2">

        <img
          v-if="post.user?.profile_photo"
          :src="`/storage/${post.user.profile_photo}`"
          class="w-8 h-8 rounded-full object-cover"
        />

        <div
          v-else
          class="w-8 h-8 rounded-full bg-[#FF7608] text-white flex items-center justify-center font-bold text-sm"
        >
          {{ post.user?.username?.charAt(0).toUpperCase() }}
        </div>

        <span class="text-xs text-gray-500">
          Publicado por
          <span class="font-semibold text-[#604646]">
            {{ post.user?.username }}
          </span>
        </span>

      </div>


      <h2 class="font-bold text-2xl text-[#604646] leading-tight">
        {{ post.title }}
      </h2>


      <div class="flex items-center gap-1.5 text-gray-700">

        <svg
          xmlns="http://www.w3.org/2000/svg"
          viewBox="0 0 24 24"
          fill="#FF7608"
          class="w-5 h-5"
        >
          <path
            fill-rule="evenodd"
            d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.258 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354l-4.628 2.825c-.996.608-2.231-.289-1.96-1.425l1.258-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z"
            clip-rule="evenodd"
          />
        </svg>

        <span class="text-lg font-medium">
          {{ averageRating(post.ratings) }}
        </span>

      </div>


      <p class="text-[#442F2F] text-sm leading-relaxed italic line-clamp-3">
        "{{ post.description }}"
      </p>

    </div>

  </a>

</template>