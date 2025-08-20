<script setup>
import { onMounted, onUnmounted, ref, watch } from 'vue'
import { useRouter, useRoute } from 'vue-router'

const router = useRouter()
const route = useRoute()
const books = ref([])
const showValidate = ref(false)
const removeSuccess = ref(false)
let deleteBookId = null
const getItems = async (dataFile,status)=>{
  if(status === null || status === undefined){
    try{
    await fetch(import.meta.env.VITE_APP_URL + dataFile)
    const response = await fetch(import.meta.env.VITE_APP_URL + dataFile)
    const data = await response.json()
    return data
    
    }catch(e){
      console.error('Error fetching data:', e)
      return []
    }
  }else{
    try{
    await fetch(import.meta.env.VITE_APP_URL + dataFile)
    const response = await fetch(import.meta.env.VITE_APP_URL + dataFile + '?' + status)
    const data = await response.json()
    return data
    }catch(e){
      console.error('Error fetching data:', e)
      return []
    }
  }
  
}
  const openBookDetails = (id) => {
    router.push({ name: 'BookDetail', params: { "id": id } })
}
const unMarkThisBook = async () => {
  showValidate.value = !showValidate.value
  try {
    const response = await fetch(import.meta.env.VITE_APP_URL + 'bookRouter.php?'+'id=' + deleteBookId, {
      method: 'PATCH',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ markChapter: null })
    })
    if(response.status === 204){
      removeSuccess.value = true
    }
  } catch (error) {
    console.error('Error unmarking book:', error)
  }
}
onMounted(async() => {
  if(route.path === '/reading'){
    books.value = await getItems('bookRouter.php', 'status=reading')
    console.log('Books updated:', books.value)
  }else{
    books.value = await getItems('bookRouter.php')
  }
})
watch(() => [route.path, removeSuccess.value],
  async () => {
    if(route.path === '/reading' || removeSuccess.value){
      books.value = await getItems('bookRouter.php', 'status=reading')
      console.log('Books updated:', books.value)
      removeSuccess.value = false
    }else{
      books.value = await getItems('bookRouter.php')
      console.log('Books updated:', books.value)
    }
  }
)
const setDeleteBook = (bookId) => {
  deleteBookId = bookId
  changePopUpStatus()
}
const changePopUpStatus = () => {
  showValidate.value = !showValidate.value
}
onUnmounted(() => {
  books.value = []
})

</script>

<template>
  <div class=" bg-black  min-h-screen">
    <div>
      <img src="" class=" w-screen bg-cover"></img>
    </div>
    <nav v-if="route.path === '/reading'" class="p-4 text-xs flex items-center justify-start  text-white   ">
      <router-link to="/booklist" class="mr-2">
        <p class=" underline mr-2">
          home
        </p>
      </router-link>
      
      <p class="mr-2">
        >
      </p>
      <p class=" underline">
        myList
      </p>
    </nav>
    <div v-if="route.path === '/reading'" class=" w-[90%] m-auto">
      <h1  v-show="books !== null && books !== undefined && books.length !== 0" class=" text-white text-[24px] font-bold m-4">
        กำลังอ่าน
      </h1>
    </div>
    <div v-if="route.path !== '/reading'" class=" w-[90%] m-auto flex justify-between items-center p-4">
        <h1 class=" text-white text-[24px] font-bold">
          latest updated
        </h1>
        <router-link to="/reading">
        <h2 class=" hover:underline  text-white text-[20px] font-bold">
          กำลังอ่าน
        </h2>
        </router-link>
        
    </div>
    <ul class=" flex  w-full flex-wrap justify-start m-auto">
      <li @click="openBookDetails(book.bookId)" v-for="book in books" :key="book.bookId" class=" max-[426px]:w-[150px] max-[426px]:h-[200px] w-52 h-64 m-4 relative  group">
          <img src="../assets/book_cover.jpg" alt="Book Cover" class=" object-cover ">
          <div class=" bottom-0  p-2 w-full group-hover:opacity-100  bg-black opacity-70  absolute flex justify-between items-center">
            <div>
              <h2 class="text-[16px] border-b-white w-full h-[20px]  overflow-hidden group-hover:opacity-100 group-hover:-translate-y-1 font-bold text-white">{{ book.bookName }}</h2>
              <p class=" text-[12px] overflow-hidden group-hover:opacity-100 group-hover:-translate-y-1 text-gray-300">{{ book.bookType }}</p>
              <p class=" text-red-600 text-[12px] group-hover:opacity-100 group-hover:-translate-y-1">
              กำลังอ่าน chapter: {{ book.markChapter !== null ? book.markChapter : 'ยังไม่มีการบันทึก' }}
            </p>
            </div>
            <div v-if="route.path === '/reading'">
              <button @click.stop="setDeleteBook(book.bookId)" class=" hover:w-7 hover:h-7 border  w-6 h-6">
                <img src="../assets/bin.png" class=" bg-cover"></img>
              </button>
            </div>
          </div>
      </li>
    </ul>
    <div v-if="books.length === 0" class=" text-white text-center text-[24px]">
      <p>
        ยังไม่มีหนังสือ
      </p>
  </div>
  <div v-show="showValidate" class=" border-white w-1/4 fixed bottom-[50%] left-[35%] bg-[#4d4646] h-[200px] p-4 rounded-lg shadow-lg" v-if="route.path === '/reading'">
    <p class=" text-xl text-white">
      Do you want to remove this book mark?
    </p>
    <div class=" h-full w-[50%] flex justify-between items-center m-auto">
      <button class=" w-18 h-12 bg-red-500 text-white rounded-lg" @click="unMarkThisBook">
        yes
      </button>
      <button @click="changePopUpStatus" class=" w-18 h-12 bg-gray-300 text-black rounded-lg">
        cancel
      </button>
    </div>
  </div>
  </div>
</template>

<style scoped>

</style>
