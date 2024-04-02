import OSS from 'ali-oss';
import {configs, paths, status} from '@/constants/index';

const state = {
    files: {},
};

const getters = {};

const actions = {
        async startUpload({commit, dispatch}, data) {

            const ossInfo = (await axios.get('/api/system/info/oss')).data.rst;

            const client = new OSS(ossInfo);

            const headers = {
                // 指定Object的存储类型。
                // 'x-oss-storage-class': 'Standard',
                // 指定Object标签，可同时设置多个标签。
                // 'x-oss-tagging': 'Tag1=1&Tag2=2',
                // 指定初始化分片上传时是否覆盖同名Object。此处设置为true，表示禁止覆盖同名Object。
                'x-oss-forbid-overwrite': 'true'
            }

            // const headers = {
            //     // 指定Object的存储类型。
            //     'x-oss-storage-class': 'Standard',
            //     // 指定Object的访问权限。
            //     'x-oss-object-acl': 'private',
            //     // 通过文件URL访问文件时，指定以附件形式下载文件，下载后的文件名称定义为example.jpg。
            //     // 'Content-Disposition': 'attachment; filename="example.jpg"'
            //     // 设置Object的标签，可同时设置多个标签。
            //     'x-oss-tagging': 'Tag1=1&Tag2=2',
            //     // 指定PutObject操作时是否覆盖同名目标Object。此处设置为true，表示禁止覆盖同名Object。
            //     'x-oss-forbid-overwrite': 'true',
            // };

            // async function put(task_id) {
            //     let target = state.files[task_id].file;
            //     try {
            //         // 填写OSS文件完整路径和本地文件的完整路径。OSS文件完整路径中不能包含Bucket名称。
            //         // 如果本地文件的完整路径中未指定本地路径，则默认从示例程序所属项目对应本地路径中上传文件。
            //         const result = await client.put('input_video/' + target.name, target, {
            //                 headers
            //             }
            //             // 自定义headers
            //             //,{headers}
            //         );
            //         console.log(result);
            //     } catch (e) {
            //         console.log(e);
            //     }
            // }
            //
            // put(data.task_id);

            let checkpoint;
            let task_id = data.task_id;
            let target = state.files[task_id].file;
            const videoPath = 'input_video/' + new Date().getTime() + '_' + target.name;
            const snapshotPath = videoPath + '.snapshot.jpg';

            async function resumeUpload() {
                // 重试五次。
                let result;
                for (let i = 0; i < 5; i++) {
                    try {
                        result = await client.multipartUpload(videoPath, target, {
                            checkpoint,
                            headers,
                            async progress(percentage, cpt) {
                                checkpoint = cpt;
                                // Object的上传进度。
                                // console.log(parseInt(percentage * 100));
                                commit("updateUpload", {task_id, progress: parseInt(percentage * 100)});
                            },
                        });

                        console.log(result);

                        break; // 跳出当前循环。
                    } catch (e) {
                        console.log(e);
                    }
                }

                // const result3 = await client.get('input_video/1674023435848_Movie_19_(CM21).mp4', {process: 'video/snapshot,t_1000,m_fast'});
                // console.log(result3);
                //
                // const result4 = await client.put('input_video/test.jpg', result3.content);
                // console.log(result4);

                // snapshot取得
                const snap = await client.processObjectSave(
                    videoPath,
                    snapshotPath,
                    'video/snapshot,t_1000,m_fast',
                );
                console.log(snap);

                result.image_name = snapshotPath;

                // 解像度取得
                const imageInfo = await client.get(snapshotPath, {process: 'image/info'});
                console.log(imageInfo);
                const imgData = JSON.parse(imageInfo.content.toString());
                console.log({
                    // mime: mime.getType(imgData.Format.value),
                    // size: parseInt(imgData.FileSize.value, 10),
                    // url: path,
                    width: parseInt(imgData.ImageWidth.value, 10),
                    height: parseInt(imgData.ImageHeight.value, 10),
                    format: imgData.Format.value,
                });

                result.resolution_x = parseInt(imgData.ImageWidth.value, 10);
                result.resolution_y = parseInt(imgData.ImageHeight.value, 10);

                const videoUrl = await client.signatureUrl(videoPath, {expires: 32400});
                console.log(videoUrl);

                result.video_path = videoUrl;

                const snapshotUrl = await client.signatureUrl(snapshotPath, {expires: 32400});
                console.log(snapshotUrl);

                result.image_path = snapshotUrl;

                commit("completeUpload", {task_id, result});
            }

            resumeUpload();
        },
        endUpload({commit, dispatch}, data) {
            commit("clearUpload", data);
        }
    }
;

const mutations = {
    initUpload(state, data) {
        state.files[data.task_id] = {file: data.file, progress: 0, status: 'inited'};
    },
    updateUpload(state, data) {
        if (state.files[data.task_id].status === 'inited') {
            state.files[data.task_id].status = 'uploading';
        }
        if (state.files[data.task_id].status === 'uploading') {
            state.files[data.task_id].progress = data.progress;
        }
    },
    completeUpload(state, data) {
        let task_id = data.task_id;
        state.files[task_id].result = {};
        state.files[task_id].result.image_name = data.result.image_name;
        state.files[task_id].result.image_path = data.result.image_path;
        state.files[task_id].result.video_name = data.result.name;
        state.files[task_id].result.video_path = data.result.video_path;
        // state.files[task_id].result.duration = 8963;
        state.files[task_id].result.resolution_x = data.result.resolution_x;
        state.files[task_id].result.resolution_y = data.result.resolution_y;

        window.axios.post('/api/task/upload/complete/' + task_id, {
            'data': state.files[task_id].result,
        }).then(response => {
            let data = response.data;
            if (data.status === status.RES_JSON_STATUS_NORMAL) {
                state.files[task_id].result.task = data.task;
                state.files[task_id].result.file = data.file;
                state.files[task_id].result.taskVertices = data.taskVertices;
                state.files[task_id].progress = 100;
                state.files[task_id].status = 'uploaded';
            }
        });
    },
    clearUpload(state, data) {
        delete state.files[data.task_id];
    },
};

export default {
    state,
    getters,
    actions,
    mutations
}
