//require("@/bootstrap");


import VideoIndex from "./../../views/SoundIndex.vue"

import VideoEdit from "./../../views/SoundEdit.vue"
 

window.router.addRoute({ path: '/sound', component: VideoIndex, name: "module.sounds.index"})

window.router.addRoute({ path: '/sound/create', component: VideoEdit, name: "module.sounds.create" })

window.router.addRoute({ path: '/sound/:id/edit', component: VideoEdit, name: "module.sounds.edit", props: true})

