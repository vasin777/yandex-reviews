<template>
  <div>
    <Loader :visible="loading" />
    <div v-if="result?.success">
      <div class="flex gap-2 justify-between mb-[9px] max-w-[1200px]">
        <YandexMapButton :url="result?.link_to_map" />
        <div class="flex gap-2 items-center;">
          <Select v-model="sortBy" :options="sortOptions" :disabled="loading" size="small" @change="changeSorting"
            class="min-w-[130px]" />
          <Button text="Обновить кэш" :disabled="loading" class="font-[400]" :class="{ 'animate-spin': loading }"
            @click="parseReviews(1, true)" />
        </div>
      </div>

      <div class="relative">
        <div class="flex gap-[20px]">
          <div v-if="result.reviews?.length > 0" class="space-y-5">
            <ReviewCard v-for="review in result.reviews" :key="review.index" :date="review.date_raw"
              :rating="Number(review.rating) || 0" :author="review.author" :text="review.text || 'Нет текста отзыва'"
              :author-url="review.author_url" :level="review.level" />
          </div>

          <div v-else-if="result.reviews?.length === 0" class="text-center py-10 text-gray-500 bg-gray-50 rounded-lg">
            <p>Отзывы не найдены</p>
          </div>


          <RatingCard :rating="rating.overall_rating?.rating || 0"
            :total-reviews="rating.overall_rating?.total_reviews || 0" />
        </div>
      </div>

      <Pagination v-if="result.pagination?.total_pages > 1" :current-page="result.pagination.current_page"
        :total-pages="result.pagination.total_pages" :disabled="loading" :sticky="true" @page-change="changePage"
        class="mt-5 -mx-[26px]" />
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref, watch } from 'vue';
import axios from 'axios';
import Loader from '@/Components/UI/Loader.vue';
import Pagination from '@/Components/UI/Pagination.vue';
import ReviewCard from '@/Components/ReviewCard.vue';
import RatingCard from '@/Components/RatingCard.vue';
import YandexMapButton from '@/Components/YandexMapButton.vue';
import Button from '@/Components/UI/Button.vue';
import Select from '@/Components/UI/Select.vue';

const loading = ref(false);
const error = ref(null);
const result = ref(null);
const currentPage = ref(1);
const rating = ref({});
const sortBy = ref('');

const sortOptions = [
  { value: '', label: 'По умолчанию' },
  { value: 'date', label: 'По новизне' }
];

const parseReviews = async (page = 1, refresh = undefined) => {
  loading.value = true;
  error.value = null;
  currentPage.value = page;

  result.value = null;

  try {
    const response = await axios.get('/api/reviews', {
      params: { page, per_page: 20, sort_by: sortBy.value, refresh }
    });
    result.value = response.data;
  } catch (err) {
    error.value = err.response?.data || err.message;
    console.error('Ошибка загрузки:', err);
    result.value = null;
  } finally {
    loading.value = false;
  }
};

const overallRating = async () => {
  try {
    const response = await axios.get('/api/overall-rating');
    rating.value = response.data;
  } catch (err) {
    console.error('Ошибка загрузки общего рейтинга:', err);
  }
};

const changePage = async (page) => {
  if (page && !loading.value) {
    await parseReviews(page);
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }
};

const changeSorting = async () => {
  if (loading.value) return;
  await parseReviews(1);
};

watch(sortBy, async (newValue, oldValue) => {
  if (newValue !== oldValue && result.value) {
    await parseReviews(1);
  }
});

onMounted(async () => {
  try {
    await Promise.all([
      parseReviews(1),
      overallRating()
    ]);
  } catch (err) {
    console.error('Ошибка загрузки:', err);
  }
});
</script>