<script setup lang="ts">
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { User, type NavItem } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { LayoutGrid, LineChart, Receipt, Wallet, Layers, Lock, Coins, Users  } from 'lucide-vue-next';
import AppLogo from './AppLogo.vue';
import { ref } from 'process';

const page = usePage();
const user = page.props.auth.user as User;

let adminMenu = [];
adminMenu = [
  {
    title: 'Dashboard',
    href: '/dashboard',
    icon: LayoutGrid,
  },    
  {
    title: 'Investment',
    href: '/investment',
    icon: LineChart,   // 📈 better for investments
  },
  {
    title: 'Transaction',
    href: '/transaction',
    icon: Receipt,     // 🧾 receipt icon for transactions
  },
  {
    title: 'Withdrawal',
    href: '/withdrawal',
    icon: Wallet,      // 👛 wallet for withdrawals
  },
  {
    title: 'Levels',
    href: '/levels',
    icon: Layers,      // 🗂️ levels icon
  },
  {
    title: 'Locking Period',
    href: '/locking-period',
    icon: Lock,        // 🔒 lock for locking period
  },
  {
    title: 'Crypto Wallet',
    href: '/crypto-wallet',
    icon: Coins,       // 🪙 coins for crypto wallet
  },
  {
    title: 'Users',
    href: '/users',
    icon: Users,       // 👥 users management
  },
  {
      title: 'Layer Investers',
      href: '/level-user',
      icon: Users,      
    }
];
let userMenu = [];
userMenu = [
    {
        title: 'Dashboard',
        href: '/dashboard',
        icon: LayoutGrid,
    },    
    {
        title: 'Fund',
        href: '/investment',
        icon: LineChart,
    },
    {
        title: 'Transaction',
        href: '/transaction',
        icon: Receipt,
    },
    {
        title: 'Withdrawal',
        href: '/withdrawal',
        icon: Wallet,
    },
    {
      title: 'Layer Investers',
      href: '/level-user',
      icon: Users,      
    }
];

const mainNavItems: NavItem[] = user.role=='admin' ? adminMenu : userMenu;

const footerNavItems: NavItem[] = [
    /*{
        title: 'Github Repo',
        href: 'https://github.com/laravel/vue-starter-kit',
        icon: Folder,
    },
    {
        title: 'Documentation',
        href: 'https://laravel.com/docs/starter-kits#vue',
        icon: BookOpen,
    },*/
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="route('dashboard')">
                            <AppLogo />
                        </Link>
                        <div v-if="user.role=='user'">Wallet : <span style="font-size: 16px;font-weight: bold;color: green;">{{ user.wallet.toLocaleString('en-IN', { minimumFractionDigits: 2 }) }}$</span></div>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
