<script setup>
import router from '@/router'
import { onMounted, ref } from 'vue'
import { useRoute, RouterLink } from 'vue-router'
const route = useRoute()
const book = ref(null)
const writer = ref(null)
const chapters= ref([])
const selectingChapter = ref(null)
const getItemById = async (dataFile,id)=>{
  const res = await fetch(import.meta.env.VITE_APP_URL + dataFile + id,{
    method: 'GET',
    headers: {
      'Content-Type': 'application/json'
    },
  })
  if(res.status === 200){
    const data = await res.json()
    return data
  }
}
const updateItemById = async (dataFile,id,newData)=>{
  const res = await fetch(import.meta.env.VITE_APP_URL + dataFile + id,{
    method: 'PATCH',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify(newData)
  })
  console.log(res.status)
}
onMounted(async() => {
  book.value = await getItemById('bookRouter.php?id=',route.params.id)
  chapters.value.length = book.value.chapters
  writer.value = await getItemById('writerRouter.php?id=',book.value.writerId)
})

const selectChapter = (index) => {
  selectingChapter.value = index
  console.log('Selected chapter:', index)
}

const markThisPage = async () => {
  if (selectingChapter.value !== null) {
    await updateItemById('bookRouter.php?id=', book.value.bookId, {
      markChapter: selectingChapter.value
    })
    router.push('/reading')
  }
}

</script>

<template>
  <div class=" bg-[#323232] min-h-screen">
    <nav class="p-4 text-xs flex items-center justify-start  text-white   ">
      <router-link to="/booklist" class="mr-2">
        <p class=" underline mr-2">
          home
        </p>
      </router-link>
      
      <p class="mr-2">
        >
      </p>
      <p class=" underline">
        {{ book !== null ? book.bookName : 'Loading...' }}
      </p>
    </nav>
    <div class=" flex p-4">
      <div class=" flex-1 w-1/4 h-1/2 ">
        <img src="../assets/book_cover.jpg" alt="Book Cover" class="w-full  object-cover"></img>
      </div>
      <div class=" flex-3 p-4">
        <div class=" flex-1 bg-black  w-[90%] p-4">
          <h1 class=" text-[24px] font-bold text-white">
            {{ book !== null ? book.bookName : 'Loading...' }}
          </h1>
          <p class=" text-[16px] text-gray-400">
            {{ writer !== null ? writer.writerName : 'Loading...' }}
          </p>
        </div>
        <div class=" flex flex-col flex-3 h-full w-[90%] p-4">
          <p class=" text-white text-[16px]">
            chapters
          </p>
          <div class=" w-[90%] m-2">
            <button @click="selectChapter(index)" :class="index === selectingChapter ? 'bg-gray-400' : 'bg-white' "  class="  border w-12 h-12 m-2" :v-if="book !== null" v-for="index in chapters.length" :key="index">
            {{ index }}
          </button>
          </div>
          <button @click="markThisPage" :class="selectingChapter !== null ? 'bg-green-500' : 'bg-green-300 disabled:'" class=" w-18 h-12 border self-end">
            mark
          </button>
          
        </div>
      </div>
    </div>
    <div v-show="selectingChapter !== null" class=" flex justify-center items-center w-full h-screen bg-gray-500">
      <h1 class=" text-6xl text-white">
        {{ selectingChapter }}
      </h1> 
    </div>
  </div>
</template>

<style scoped>

</style>