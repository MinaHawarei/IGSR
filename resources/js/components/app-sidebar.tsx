import { NavFooter } from '@/components/nav-footer'
import { NavMain } from '@/components/nav-main'
import { NavUser } from '@/components/nav-user'
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar'
import { useCapabilities } from '@/hooks/use-permissions'
import { dashboard } from '@/routes'
import type { NavItem } from '@/types'
import { Link } from '@inertiajs/react'
import {
    BookOpen,
    ClipboardList,
    FileText,
    Folder,
    GraduationCap,
    LayoutGrid,
    PenTool,
    ShieldCheck,
    UserCog,
    Users,
    Video,
} from 'lucide-react'
import AppLogo from './app-logo'

type SidebarItem = NavItem & {
    perm?: string | null
    role?: string | string[] | null
}

const staticItems: SidebarItem[] = [
    { title: 'Dashboard', href: dashboard(), icon: LayoutGrid, perm: null },
    { title: 'Departments', href: '/departments', icon: Folder, perm: 'departments.view' },
    { title: 'Programs', href: '/programs', icon: GraduationCap, perm: 'programs.view' },
    { title: 'Courses', href: '/courses', icon: BookOpen, perm: 'courses.view' },
    { title: 'Courses Dashboard', href: '/courses-dashboard', icon: BookOpen, perm: 'courses.update' },
    { title: 'User Management', href: '/admin/users', icon: UserCog, perm: 'users.view' },
    {
        title: 'Role Management',
        href: '/admin/roles',
        icon: ShieldCheck,
        perm: 'roles.view',
        role: 'superAdmin',
    },
    { title: 'Semesters', href: '/semesters', icon: BookOpen, perm: 'semesters.view' },
    { title: 'Enrollments', href: '/enrollments', icon: Users, perm: 'enrollment.view' },
    { title: 'Students', href: '/students', icon: Users, perm: 'students.view' },
    { title: 'Grades', href: '/grades', icon: ClipboardList, perm: 'grading.view' },
    { title: 'Lessons', href: '/lessons', icon: FileText, perm: 'lessons.view' },
    { title: 'Assignments', href: '/assignments', icon: PenTool, perm: 'assignments.view' },
    { title: 'Exams', href: '/exams', icon: PenTool, perm: 'exams.view' },
    { title: 'Live Classes', href: '/live-classes', icon: Video, perm: 'live_classes.view' },
]

const footerNavItems: NavItem[] = [
    {
        title: 'Repository',
        href: 'https://github.com/laravel/react-starter-kit',
        icon: Folder,
    },
    {
        title: 'Documentation',
        href: 'https://laravel.com/docs/starter-kits#react',
        icon: BookOpen,
    },
]

export function AppSidebar() {
    const { permissions, roles } = useCapabilities()

    const hasCoursesDashboard =
        staticItems.find(
            (item) =>
                item.title === 'Courses Dashboard' &&
                (!item.perm || permissions.includes(item.perm)),
        ) !== undefined

    const mainNavItems: NavItem[] = staticItems
        .filter((item) => {
            if (item.perm && !permissions.includes(item.perm)) {
                return false
            }

            if (item.role) {
                const allowedRoles = Array.isArray(item.role) ? item.role : [item.role]
                if (!allowedRoles.some((role) => roles.includes(role))) {
                    return false
                }
            }

            if (hasCoursesDashboard && item.title === 'Courses') {
                return false
            }

            return true
        })
        .map(({ perm: _perm, role: _role, ...item }) => item)

    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href={dashboard()} prefetch>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={mainNavItems} />
            </SidebarContent>

            <SidebarFooter>
                <NavFooter items={footerNavItems} className="mt-auto" />
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    )
}

