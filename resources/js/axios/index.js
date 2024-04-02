import axios from 'axios';

import NProgress from 'nprogress';
import 'nprogress/nprogress.css';
import { status } from '@/constants/index.js';
import { logOut } from "@/mixins/Auth.js";


NProgress.configure({ showSpinner: false });

axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

const axiosInstance = axios.create({
});
const setCSRFToken = () => {
  return axiosInstance.get('sanctum/csrf-cookie'); // resolves to '/api/csrf-cookie'.
}

axios.interceptors.request.use(async function (config) {
  NProgress.start();
  if (
    config.method == 'post' ||
    config.method == 'put' ||
    config.method == 'delete'
  ) {
    return setCSRFToken()
      .then(response => config);
  } else {
    return config
  }

}, function (error) {
  NProgress.done();
  return Promise.reject(error.response);
});

axios.interceptors.response.use(function (response) {
  NProgress.done();

  let data = response.data;

  //文件下载相关的内容，暂时注释
  // if (
  //     response.request.responseType === 'blob' &&
  //     data instanceof Blob &&
  //     data.type &&
  //     data.type.toLowerCase().indexOf('json') !== -1
  // ) {
  //     alert('システムエラーが発生しました。管理者にご連絡ください。');
  //     return Promise.reject(response);
  // }

  if (data.status === status.RES_JSON_STATUS_NORMAL) {
    return response;
  }

  if (data.status === status.RES_JSON_STATUS_APP_ERROR) {
    switch (data.errorCode) {
      case 401:
      case 419:
        logOut()
        window.location.href = '/';
        break;
      default:alert(data.msg);
    }


    return Promise.reject(response);
  } else if (data.status === status.RES_JSON_STATUS_SYS_ERROR) {
    alert('システムエラーが発生しました。');
    return Promise.reject(response);
  }

  return response;
}, function (error) {
  if (error.response) {
    switch (error.response.errorCode) {
      case 401:
      case 419:
        // alert('認証期限が切れました。再ログインしてください。');
        logOut()
        window.location.href = '/';
        break;
      default:
        alert('システムエラーが発生しました。');
    }
  }
  NProgress.done();
  return Promise.reject(error.response);
});
export default axios;