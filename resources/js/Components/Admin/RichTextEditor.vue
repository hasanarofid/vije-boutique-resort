<script setup>
import { ref, onMounted, watch } from 'vue';
import { Bold, Italic, Underline, List, ListOrdered, Quote, Link2, Image as ImageIcon } from 'lucide-vue-next';

const props = defineProps({
  modelValue: {
    type: String,
    default: '',
  },
  minHeight: {
    type: String,
    default: '200px',
  },
});

const emit = defineEmits(['update:modelValue']);
const editorRef = ref(null);

onMounted(() => {
  if (editorRef.value) {
    editorRef.value.innerHTML = props.modelValue || '';
  }
});

watch(() => props.modelValue, (val) => {
  if (editorRef.value && editorRef.value.innerHTML !== val) {
    editorRef.value.innerHTML = val || '';
  }
});

const syncContent = () => {
  if (editorRef.value) {
    emit('update:modelValue', editorRef.value.innerHTML);
  }
};

const execCmd = (command, value = null) => {
  document.execCommand(command, false, value);
  syncContent();
};

const insertLink = () => {
  const url = prompt('Masukkan URL link:');
  if (url) execCmd('createLink', url);
};

const insertImageUrl = () => {
  const url = prompt('Masukkan URL gambar:');
  if (url) execCmd('insertImage', url);
};
</script>

<template>
  <div class="border border-[#D9CEB2] rounded-xl overflow-hidden bg-white">
    <div class="flex flex-wrap items-center gap-1 p-2 bg-[#FAF8F5] border-b border-[#E6DEC9]">
      <button type="button" @click="execCmd('bold')" class="p-2 rounded-lg hover:bg-[#E6DEC9]/60" title="Bold"><Bold class="w-4 h-4" /></button>
      <button type="button" @click="execCmd('italic')" class="p-2 rounded-lg hover:bg-[#E6DEC9]/60" title="Italic"><Italic class="w-4 h-4" /></button>
      <button type="button" @click="execCmd('underline')" class="p-2 rounded-lg hover:bg-[#E6DEC9]/60" title="Underline"><Underline class="w-4 h-4" /></button>
      <span class="w-px h-5 bg-[#D9CEB2] mx-1"></span>
      <button type="button" @click="execCmd('formatBlock', 'H2')" class="px-2.5 py-1 text-xs font-serif font-bold rounded-lg hover:bg-[#E6DEC9]/60">H2</button>
      <button type="button" @click="execCmd('formatBlock', 'H3')" class="px-2.5 py-1 text-xs font-serif font-bold rounded-lg hover:bg-[#E6DEC9]/60">H3</button>
      <button type="button" @click="execCmd('formatBlock', 'P')" class="px-2.5 py-1 text-xs rounded-lg hover:bg-[#E6DEC9]/60">P</button>
      <span class="w-px h-5 bg-[#D9CEB2] mx-1"></span>
      <button type="button" @click="execCmd('insertUnorderedList')" class="p-2 rounded-lg hover:bg-[#E6DEC9]/60" title="Bullet List"><List class="w-4 h-4" /></button>
      <button type="button" @click="execCmd('insertOrderedList')" class="p-2 rounded-lg hover:bg-[#E6DEC9]/60" title="Numbered List"><ListOrdered class="w-4 h-4" /></button>
      <button type="button" @click="execCmd('formatBlock', 'BLOCKQUOTE')" class="p-2 rounded-lg hover:bg-[#E6DEC9]/60" title="Quote"><Quote class="w-4 h-4" /></button>
      <span class="w-px h-5 bg-[#D9CEB2] mx-1"></span>
      <button type="button" @click="insertLink" class="p-2 rounded-lg hover:bg-[#E6DEC9]/60" title="Insert Link"><Link2 class="w-4 h-4" /></button>
      <button type="button" @click="insertImageUrl" class="p-2 rounded-lg hover:bg-[#E6DEC9]/60" title="Insert Image URL"><ImageIcon class="w-4 h-4" /></button>
    </div>
    <div
      ref="editorRef"
      contenteditable="true"
      @input="syncContent"
      :style="{ minHeight }"
      class="p-5 text-sm leading-relaxed text-[#222222] focus:outline-none prose max-w-none"
    ></div>
  </div>
</template>
