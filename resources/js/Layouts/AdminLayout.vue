<script setup>
import { ref, computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { 
  LayoutDashboard, 
  BedDouble, 
  CalendarCheck, 
  Users, 
  Settings, 
  LogOut, 
  ExternalLink, 
  Menu, 
  X,
  ChevronDown,
  ChevronRight,
  ShieldCheck,
  Compass,
  Sparkles,
  Globe,
  BarChart3,
  Bell
} from 'lucide-vue-next';

const page = usePage();
const currentUser = computed(() => page.props.auth?.user || { name: 'Administrator', email: 'admin@vijeboutiqueresort.com' });

const isMobileSidebarOpen = ref(false);
const openGroups = ref({
  'Resort & Booking': false,
  'Custom Halaman Depan': false,
  'Marketing & Finance': false,
});

const toggleGroup = (name) => {
  openGroups.value[name] = !openGroups.value[name];
};

const isGroupOpen = (item) => {
  if (openGroups.value[item.name]) return true;
  return item.children?.some(c => c.current) || false;
};

const userRoles = computed(() => currentUser.value?.roles?.map(r => r.name) || []);
const isSuperAdmin = computed(() => userRoles.value.includes('super_admin') || currentUser.value?.username === 'superadmin');
const isAdmin = computed(() => userRoles.value.includes('admin') || isSuperAdmin.value);
const isContentCreatorOnly = computed(() => userRoles.value.includes('content_manager') && !isAdmin.value);

const navigation = computed(() => {
  if (isContentCreatorOnly.value) {
    return [
      { name: 'Artikel & Stories', href: route('admin.posts.index'), icon: Sparkles, current: route().current('admin.posts.*') },
    ];
  }

  const marketingChildren = [
    { name: 'UTM Tracking', href: route('admin.utm-tracking.index'), current: route().current('admin.utm-tracking.*') },
  ];
  if (userRoles.value.includes('finance') || isSuperAdmin.value) {
    marketingChildren.push({ name: 'Alaric & Finance', href: route('admin.finance.index'), current: route().current('admin.finance.*') });
  }

  const items = [
    { name: 'Overview', href: route('admin.dashboard'), icon: LayoutDashboard, current: route().current('admin.dashboard') },
    {
      name: 'Resort & Booking',
      icon: BedDouble,
      children: [
        { name: 'Rooms & Villas', href: route('admin.rooms.index'), current: route().current('admin.rooms.*') },
        { name: 'Reservations', href: route('admin.bookings.index'), current: route().current('admin.bookings.*') },
      ],
    },
    {
      name: 'Custom Halaman Depan',
      icon: Globe,
      children: [
        { name: 'Website & Hero CMS', href: route('admin.pages.index'), current: route().current('admin.pages.*') },
        { name: 'Menu & Navigasi', href: route('admin.menus.index'), current: route().current('admin.menus.*') },
        { name: 'Artikel & Stories', href: route('admin.posts.index'), current: route().current('admin.posts.*') },
        { name: 'Languages & Locale', href: route('admin.languages.index'), current: route().current('admin.languages.*') },
      ],
    },
    {
      name: 'Marketing & Finance',
      icon: BarChart3,
      children: marketingChildren,
    },
  ];

  if (isAdmin.value) {
    items.push({ name: 'User & Roles', href: route('admin.users.index'), icon: Users, current: route().current('admin.users.*') });
  }

  return items;
});

const logout = () => {
  router.post(route('logout'));
};
</script>

<template>
  <div class="min-h-screen bg-[#FAF8F5] text-[#222222] font-sans flex flex-col selection:bg-[#C5A059] selection:text-white">
    <!-- Top Quiet Luxury Accent Bar -->
    <div class="h-1 bg-gradient-to-r from-[#1C2826] via-[#C5A059] to-[#1C2826]"></div>

    <div class="flex-1 flex flex-col lg:flex-row overflow-hidden">
      <!-- Desktop Sidebar (Fixed Full Height) -->
      <aside class="hidden lg:flex lg:flex-col lg:fixed lg:inset-y-0 lg:left-0 w-72 bg-[#1C2826] text-[#FAF8F5] border-r border-[#2B3023] z-30 shrink-0">
        <!-- Brand Header -->
        <div class="p-6 border-b border-[#2B3023] flex items-center justify-between">
          <Link :href="route('admin.dashboard')" class="flex items-center gap-3">
            <img src="/images/vije-logo.webp" alt="Vije Logo" class="h-9 w-auto object-contain shrink-0" />
            <div class="flex flex-col">
              <span class="font-serif text-base tracking-widest text-[#FAF8F5] font-light uppercase">Vije Boutique</span>
              <span class="text-[8px] tracking-[0.25em] text-[#C5A059] uppercase font-sans">Resort & Management</span>
            </div>
          </Link>
          <span class="inline-flex p-1.5 rounded-full bg-[#C5A059]/20 text-[#C5A059] text-xs">
            <Sparkles class="w-3.5 h-3.5" />
          </span>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 p-4 space-y-1.5 overflow-y-auto">
          <div class="px-3 py-2 text-[10px] tracking-[0.2em] font-mono text-[#C5A059]/70 uppercase">Management</div>
          
          <template v-for="item in navigation" :key="item.name">
            <div v-if="item.children">
              <button
                type="button"
                @click="toggleGroup(item.name)"
                :class="[
                  isGroupOpen(item)
                    ? 'bg-[#2B3023]/70 text-[#C5A059] font-medium'
                    : 'text-[#FAF8F5]/70 hover:bg-[#2B3023]/60 hover:text-[#FAF8F5]',
                  'w-full flex items-center justify-between px-3.5 py-3 rounded-r-xl text-xs transition-all duration-200 group'
                ]"
              >
                <span class="flex items-center gap-3.5">
                  <component :is="item.icon" :class="[isGroupOpen(item) ? 'text-[#C5A059]' : 'text-[#FAF8F5]/50 group-hover:text-[#FAF8F5]', 'w-4 h-4 shrink-0']" />
                  <span class="tracking-wide">{{ item.name }}</span>
                </span>
                <ChevronDown class="w-3.5 h-3.5 transition-transform duration-200" :class="isGroupOpen(item) ? 'rotate-180 text-[#C5A059]' : 'opacity-60'" />
              </button>

              <div v-if="isGroupOpen(item)" class="mt-1 ml-5 pl-3 border-l border-[#C5A059]/30 space-y-1">
                <Link
                  v-for="child in item.children"
                  :key="child.name"
                  :href="child.href"
                  :class="[
                    child.current
                      ? 'text-[#C5A059] font-medium bg-[#2B3023]/50'
                      : 'text-[#FAF8F5]/65 hover:text-[#FAF8F5] hover:bg-[#2B3023]/30',
                    'block px-3 py-2 rounded-lg text-xs transition-colors'
                  ]"
                >
                  {{ child.name }}
                </Link>
              </div>
            </div>

            <Link
              v-else
              :href="item.href"
              :class="[
                item.current 
                  ? 'bg-[#2B3023] text-[#C5A059] font-medium border-l-2 border-[#C5A059]' 
                  : 'text-[#FAF8F5]/70 hover:bg-[#2B3023]/60 hover:text-[#FAF8F5]',
                'flex items-center gap-3.5 px-3.5 py-3 rounded-r-xl text-xs transition-all duration-200 group'
              ]"
            >
              <component :is="item.icon" :class="[item.current ? 'text-[#C5A059]' : 'text-[#FAF8F5]/50 group-hover:text-[#FAF8F5]', 'w-4 h-4 shrink-0']" />
              <span class="tracking-wide">{{ item.name }}</span>
            </Link>
          </template>

          <Link
            v-if="$page.props.auth?.user?.roles?.some(r => r.name === 'super_admin') || $page.props.auth?.user?.username === 'superadmin'"
            :href="route('admin.settings.index')"
            :class="[
              route().current('admin.settings.*')
                ? 'bg-[#2B3023] text-[#C5A059] font-medium border-l-2 border-[#C5A059]'
                : 'text-[#FAF8F5]/70 hover:bg-[#2B3023]/60 hover:text-[#FAF8F5]',
              'flex items-center gap-3.5 px-3.5 py-3 rounded-r-xl text-xs transition-all duration-200 group'
            ]"
          >
            <Compass class="w-4 h-4 shrink-0 text-[#C5A059]/70" />
            <span class="tracking-wide">SEO, GEO &amp; System</span>
          </Link>

          <div class="pt-6 px-3 py-2 text-[10px] tracking-[0.2em] font-mono text-[#C5A059]/70 uppercase">Public Resort</div>
          <a
            :href="route('home')"
            target="_blank"
            rel="noopener noreferrer"
            class="flex items-center justify-between px-3.5 py-3 rounded-xl text-xs text-[#FAF8F5]/70 hover:bg-[#2B3023]/60 hover:text-[#FAF8F5] transition-all"
          >
            <span class="flex items-center gap-3.5">
              <Compass class="w-4 h-4 text-[#C5A059]" />
              <span>Live Resort Website</span>
            </span>
            <ExternalLink class="w-3.5 h-3.5 text-[#C5A059]/70" />
          </a>
        </nav>

        <!-- User Profile Footer -->
        <div class="p-4 border-t border-[#2B3023] bg-[#16201E]">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-3 min-w-0">
              <div class="w-9 h-9 rounded-full bg-[#C5A059]/20 border border-[#C5A059]/40 flex items-center justify-center text-[#C5A059] font-serif font-bold text-sm shrink-0">
                {{ currentUser.name ? currentUser.name.charAt(0) : 'A' }}
              </div>
              <div class="truncate">
                <p class="text-xs font-medium text-[#FAF8F5] truncate">{{ currentUser.name }}</p>
                <p class="text-[10px] text-[#C5A059] uppercase tracking-wider font-mono">Administrator</p>
              </div>
            </div>

            <button 
              @click="logout" 
              title="Logout"
              class="p-2 text-[#FAF8F5]/50 hover:text-rose-300 hover:bg-rose-950/30 rounded-lg transition-colors cursor-pointer"
            >
              <LogOut class="w-4 h-4" />
            </button>
          </div>
        </div>
      </aside>

      <!-- Mobile Topbar -->
      <div class="lg:hidden flex flex-col w-full">
        <header class="bg-[#1C2826] text-[#FAF8F5] border-b border-[#2B3023] h-16 px-4 flex items-center justify-between sticky top-0 z-40">
          <Link :href="route('admin.dashboard')" class="flex flex-col">
            <span class="font-serif text-base tracking-widest text-[#FAF8F5] uppercase">Vije Boutique</span>
            <span class="text-[8px] tracking-[0.2em] text-[#C5A059] uppercase font-sans">Admin Panel</span>
          </Link>

          <button 
            @click="isMobileSidebarOpen = !isMobileSidebarOpen"
            class="p-2 text-[#FAF8F5] hover:bg-[#2B3023] rounded-lg cursor-pointer"
          >
            <Menu v-if="!isMobileSidebarOpen" class="w-6 h-6" />
            <X v-else class="w-6 h-6" />
          </button>
        </header>

        <!-- Mobile Drawer -->
        <div 
          v-if="isMobileSidebarOpen"
          class="bg-[#1C2826] border-b border-[#2B3023] p-4 space-y-2 z-30"
        >
          <template v-for="item in navigation" :key="item.name">
            <div v-if="item.children" class="space-y-1">
              <button
                type="button"
                @click="toggleGroup(item.name)"
                :class="[
                  isGroupOpen(item) ? 'bg-[#2B3023] text-[#C5A059]' : 'text-[#FAF8F5]/80',
                  'w-full flex items-center justify-between px-4 py-3 rounded-xl text-sm font-medium'
                ]"
              >
                <span class="flex items-center gap-3">
                  <component :is="item.icon" class="w-5 h-5 text-[#C5A059]" />
                  <span>{{ item.name }}</span>
                </span>
                <ChevronDown class="w-4 h-4 transition-transform" :class="isGroupOpen(item) ? 'rotate-180' : ''" />
              </button>
              <div v-if="isGroupOpen(item)" class="pl-8 space-y-1">
                <Link
                  v-for="child in item.children"
                  :key="child.name"
                  :href="child.href"
                  @click="isMobileSidebarOpen = false"
                  :class="[
                    child.current ? 'text-[#C5A059] font-medium' : 'text-[#FAF8F5]/75',
                    'block px-3 py-2 rounded-lg text-sm'
                  ]"
                >
                  {{ child.name }}
                </Link>
              </div>
            </div>
            <Link
              v-else
              :href="item.href"
              @click="isMobileSidebarOpen = false"
              :class="[
                item.current ? 'bg-[#2B3023] text-[#C5A059]' : 'text-[#FAF8F5]/80',
                'flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium'
              ]"
            >
              <component :is="item.icon" class="w-5 h-5 text-[#C5A059]" />
              <span>{{ item.name }}</span>
            </Link>
          </template>
          <Link
            v-if="$page.props.auth?.user?.roles?.some(r => r.name === 'super_admin') || $page.props.auth?.user?.username === 'superadmin'"
            :href="route('admin.settings.index')"
            @click="isMobileSidebarOpen = false"
            :class="[
              route().current('admin.settings.*') ? 'bg-[#2B3023] text-[#C5A059]' : 'text-[#FAF8F5]/80',
              'flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium'
            ]"
          >
            <Compass class="w-5 h-5 text-[#C5A059]" />
            <span>SEO, GEO &amp; System</span>
          </Link>
          <a
            :href="route('home')"
            target="_blank"
            rel="noopener noreferrer"
            @click="isMobileSidebarOpen = false"
            class="flex items-center justify-between px-4 py-3 rounded-xl text-sm font-medium text-[#FAF8F5]/80 hover:bg-[#2B3023]/60"
          >
            <span class="flex items-center gap-3">
              <Compass class="w-5 h-5 text-[#C5A059]" />
              <span>Live Resort Website</span>
            </span>
            <ExternalLink class="w-4 h-4 text-[#C5A059]/70" />
          </a>
          <div class="pt-4 border-t border-[#2B3023] flex items-center justify-between">
            <span class="text-xs text-[#FAF8F5]/70">{{ currentUser.email }}</span>
            <button @click="logout" class="px-3 py-1.5 bg-rose-900/40 text-rose-200 text-xs rounded-lg">Logout</button>
          </div>
        </div>
      </div>

      <!-- Main Content Container -->
      <main class="flex-1 lg:pl-72 overflow-y-auto bg-[#FAF8F5]">
        <div class="p-5 sm:p-8 lg:p-10 max-w-7xl mx-auto">
        <!-- Top Quiet Header Bar -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#E6DEC9] pb-6">
          <div>
            <div class="flex items-center gap-2 text-xs text-[#1C2826]/70 uppercase tracking-widest font-mono mb-1">
              <span>Vije Boutique Resort</span>
              <span>•</span>
              <span class="text-[#C5A059]">Direct Booking Engine</span>
            </div>
            <h1 class="font-serif text-2xl sm:text-3xl text-[#1C2826] tracking-wide">
              Boutique Hospitality Control
            </h1>
          </div>

          <div class="flex items-center gap-3">
            <span class="px-3 py-1.5 bg-[#F4EFE6] border border-[#E6DEC9] rounded-full text-xs text-[#1C2826] font-mono">
              📅 {{ new Date().toLocaleDateString('id-ID', { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' }) }}
            </span>
            <Link :href="route('home')" target="_blank" class="px-4 py-2 bg-[#1C2826] hover:bg-[#2B3023] text-white text-xs tracking-wider uppercase font-medium rounded-xl transition-all shadow-sm flex items-center gap-2">
              <span>Live Site</span>
              <ExternalLink class="w-3.5 h-3.5 text-[#C5A059]" />
            </Link>
          </div>
        </div>

        <slot />
        </div>
      </main>
    </div>
  </div>
</template>
