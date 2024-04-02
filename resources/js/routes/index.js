import { createRouter, createWebHashHistory } from 'vue-router'
import routes from './routes.js';
import store from '../vuex';



const router = createRouter({
  history: createWebHashHistory(),
  routes
})

const allowedRoutes = ['price', 'priceDecide', 'planconfirm'];

// Define a new method

router.beforeEach(async (to, from, next) => {
  let isLoggedIn = store.state.auth.authenticated;
  let userEmail = store.state.auth.user.email;
  const userRole = store.state.auth.user.role;

  //用户登录了
  if (isLoggedIn) {
    //已经登录而且还想去登录------不行
    if (to.meta.middleware === "guest") {
      next({ name: "HomeSp" });
    }else if (to.meta.middleware === "auth") {
      //已经登陆了,访问的是非登录与注册
      //登录了且拥有用户信息放行
      if (userEmail) {
        if (store.state.auth.user.is_sub === false) {//判断是否订阅
        //   // If the next route is not in the allowed routes
        //   if (!allowedRoutes.includes(to.name)) {
        //     // Dispatch the update
        //     console.log('topay')
        //     if (from.name === 'price') {
        //       next(false);
        //     } else {
        //       store.dispatch('chatinfo/updateactiveMenu', { activeMenu: 'needpay' });
        //       next(false);
        //     }
        //   } else {
        //     next();
        //   }
        next();
        } else if (to.meta.requiredRoles) {
          // Check if the user role is one of the required roles
          if (to.meta.requiredRoles.includes(userRole)) {
              next();
          } else {
            // User does not have the required role, redirect to a "not authorized" page
            next({ name: 'HomeSp' });
          }
        } else {
          next();
        }
      } else {
        //登陆了且没有用户信息
        //在路由跳转之前获取用户信息且放行
        try {
          console.log("重新获取user信息")
          await store.dispatch("auth/login")
          next()
        } catch (error) {
          //登录失效，需要重新登录
          await store.dispatch('userLogout');
          next({ name: "login" })
        }
      }
    } else {
      try {
        console.log("重新获取user信息")
        await store.dispatch("auth/login")
        next()
      } catch (error) {
        //登录失效，需要重新登录
        await store.dispatch('userLogout');
        next({ name: "login" })
      }
    }
  } else {
    //未登录
    if (to.meta.middleware === "auth") {
      // next('/users/login?redirect=' + toPath);
      console.log(to.name);
      // if(from.name !== "login" && from.name !== "lawyerslogin" && from.name !== "lawyerregister" && from.name !== "register"){
      //    store.dispatch('chatinfo/updateactiveMenu', {activeMenu: 'popup'});
      //  }
      if (to.name == "planconfirm" || from.name == "freechat") {
        store.dispatch('chatinfo/updateactiveMenu', { activeMenu: 'popup' });
        next(false);
      } else if (from.name == "login" || from.name == "lawyerslogin" || from.name == "lawyerregister" || from.name == "register") {
        next(false);
      }
      else {
        next({ name: "freechat" })
      }
    } else {
      next();
    }
  }
});

export default router;