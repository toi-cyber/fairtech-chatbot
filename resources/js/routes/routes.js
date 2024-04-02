import LoginView from '../components/AppViews/LoginView.vue'
import RegisterView from '../components/AppViews/RegisterView.vue'
import UserRegisterView from '../components/AppViews/UserRegisterView.vue'
import HomeView from '../components/AppViews/HomeView.vue'
import JusticeyeChatView from '../components/AppViews/JusticeyeChatView.vue'
import EditUserView from '../components/AppViews/UserEditView.vue'
import HomeViewSp from '../components/AppViews/HomeView_sp.vue'
import lawyerListView from '../components/AppViews/LawyerManagementView/LawyerListView.vue'
import lawyerEditView from '../components/AppViews/LawyerManagementView/LawyerEditView.vue'
import lawyerCreateView from '../components/AppViews/LawyerManagementView/LawyerCreateView.vue'
import priceView from '../components/AppViews/PricePlanView/PriceView.vue'
import priceDecideView from '../components/AppViews/PricePlanView/PriceDecideView.vue'
import planconfirmView from '../components/AppViews/PricePlanView/PlanConfirmView.vue'
import SettingView from '../components/AppViews/SettingView.vue'
import chathistoryView from '../components/AppViews/HistoryView.vue'
import FreeView from '../components/AppViews/FreeView.vue'
import resetPWView from '../components/AppViews/resetPWView.vue'
import RegisterEmail from '../components/AppViews/RegisterEmail.vue'
import registerTypeView from '../components/AppViews/RegisterTypeView.vue'
import resetEmailView from '../components/AppViews/resetEmailView.vue'
const routes = [
    {
        path: '/:pathMatch(.*)*',
        redirect: '/',
    },
    {
        path: '/company',
        name: 'home',
        component: HomeView,
        meta: {
            middleware: "auth",
            requiredRoles: ['admin']
        }
    },
    {
        path: '/',
        name: 'freechat',
        component: FreeView,
        meta: {
            middleware: "guest",
        }
    },
    {
        path: '/ailawyer/:path*',
        name: 'ailawyer',
        component: FreeView,
        meta: {
            middleware: "guestOrAuth"
        }
    },
    {
        path: '/users/login',
        name: 'login',
        component: LoginView,
        meta: {
            middleware: "guest"
        }
    },
    {
        path: '/users/registerEmail',
        name: 'registerEmail',
        component: RegisterEmail,
        meta: {
            middleware: "guest"
        }
    },
    // {
    //     path: '/lawyer/login',
    //     name: 'lawyerslogin',
    //     component: LoginView,
    //     meta: {
    //         middleware: "guest"
    //     }
    // },
    // {
    //     path: '/lawyer/register',
    //     name: 'lawyerregister',
    //     component: RegisterView,
    //     meta: {
    //         middleware: "guest"
    //     }
    // },
    {
        path: '/users/update',
        name: 'update',
        component: EditUserView,
        meta: {
            middleware: "auth"
        }
    },
    {
        path: '/users/setting',
        name: 'setting',
        component: SettingView,
        meta: {
            middleware: "auth"
        }
    },
    {
        path: '/users/resetPW',
        name: 'resetPW',
        component: resetPWView,
        meta: {
            middleware: "auth"
        }
    },
    {
        path: '/users/resetEmail',
        name: 'resetEmail',
        component: resetEmailView,
        meta: {
            middleware: "auth"
        }
    },
    {
        path: '/users/chathistory',
        name: 'chathistory',
        component: chathistoryView,
        meta: {
            middleware: "auth"
        }
    },
    {
        path: '/users/register/:type',
        name: 'register',
        component: RegisterView,
        meta: {
            middleware: "guest",
        }
    },
    {
        path: '/users/registertype',
        name: 'registertype',
        component: registerTypeView,
        meta: {
            middleware: "guest",
        }
    },
    // {
    //     path: '/users/forgot-password',
    //     name: 'forgot-password',
    //     component: ForgotPWView,
    //     meta: {
    //         middleware: "guest",
    //     }
    // },
    // {
    //     path: '/users/reset-password',
    //     name: 'reset-password',
    //     component: ResetPWView,
    //     meta: {
    //         middleware: "guest",
    //     }
    // },
    {
        path: '/lawyers',
        name: 'lawyers',
        component: lawyerListView,
        meta: {
            middleware: "auth",
            showParent: true,
            requiredRoles: ['admin','lawyer']
        },
        children: [
            {
                path: 'lawyer_edit/:id',
                name: 'editlawyer',
                component: lawyerEditView,
                meta: {
                    middleware: "auth",
                    showParent: false,
                    requiredRoles: ['admin']
                }
            },
            {
                path: 'lawyer_create',
                name: 'newlawyer',
                component: lawyerCreateView,
                meta: {
                    middleware: "auth",
                    showParent: false,
                    requiredRoles: ['admin']
                }
            },
        ]
    },
    {
        path: '/price',
        name: 'price',
        component: priceView,
        meta: {
            middleware: "guestOrAuth",
            showParent: true,
        },
        children: [
            {
                path: 'plan',
                name: 'priceDecide',
                component: priceDecideView,
                meta: {
                    middleware: "auth",
                    showParent: false,
                }
            },
            {
                path: 'planconfirm',
                name: 'planconfirm',
                component: planconfirmView,
                meta: {
                    middleware: "auth",
                    showParent: false,
                }
            },
        ]

    },
    {
        path: '/AIchatbot',
        name: 'AIchatbot',
        component: JusticeyeChatView,
        meta: {
            middleware: "auth"
        },
    },
    {
        path: '/AIchatbot/:path*',
        name: 'AIchatbotWildcard',
        component: JusticeyeChatView,
        meta: {
            middleware: "auth"
        }
    },
    {
        path: '/digital/home/:path*',
        name: 'HomeSp',
        component: HomeViewSp,
        meta: {
            middleware: "auth"
        }
    },
];

export default routes
