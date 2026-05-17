<template>
  <section >

    
    <Loading v-if="loading"/>

    <div v-else>


        <form @submit.prevent="submit">


            <table class="table" >
                
                
                <tr>
                    <th colspan="2">

                        Video

                        

                        
                    </th>
                </tr>

                

                <tr>
                    <td width="150">Overskrift</td>
                    <td> 
                        
            
                        <TextField 
         
                        name="name" 
                        v-model="input.name" 
                        />

                        
                    </td>
                </tr>

        

                <tr>
                    <td>Indhold</td>
                    <td> 
                    
                        <TextEditor 
                        name="description" 
                        v-model="input.description"
                    
                        />

                    </td>
                </tr>


                <tr>
                    <td width="150">Billede</td>
                    <td> 

                        <ImageSelect
                            v-model="input.image"
                        />

                    </td>
                </tr>
            </table>


            <table class="table" >
                
                
                <tr>
                    <th colspan="2">

                        Lydfil
                        
                    </th>
                </tr>
                
        
                    <tr>
                        <td width="150">Link</td>
                        <td> 

                        <!--https://youtu.be/V8b5hTVUgNg-->

                        <input 
                        type="text" 
                        name="url" 
                        class="form-control"
                        placeholder="fx. https://example.com/music.mp3"
                        v-model="input.url"
                        />
                                
                        </td>
                    </tr>

            </table>


            <table class="table">

                <tr>
                    <th colspan="2">Kategorier</th>
                </tr>

                <tr>
                    <td width="150"></td>

                    <td>



                        <SelectCategories
                        type = "sounds"
                        v-model="input.categories"
                        :checked="false"
                        />

                    
                    </td>

                </tr>

            </table>



            <table class="table">
                    
                <tr >
                    <th colspan="2">Adgang</th>
                </tr>

                <tr >
                    <td width="150"></td>
                    <td>

                        <PublishSelection
                        v-model="input.access"
                        :selected_memberships="input.memberships"
                        />


                   
                            
                    </td>
                </tr>

            </table>


          


            <v-btn color="primary" type="submit"  :loading="submitLoading" >{{submitText}}</v-btn>

            <v-btn color="default" @click="goto('module.sounds.index')">Tilbage</v-btn>


        </form>


    </div>
    

        


  </section>
</template>

<script>


import TableEdit           from "@/Mixins/TableEdit"


export default {

    mixins: [ TableEdit ],
 
    props:{

        content: { default: "" },
        memberships: { default: null },

    },

    data(){

        

        return {
        
            input: {  
                title: "",
                resume: "",
                content: "",
                image: "",
                access: "public",
                categories: undefined,
                access: undefined,
                memberships: undefined,
                available: undefined 
            },           
  
            provioders: [{ 
                name: "youtube", 
                label: "Youtube" 
            }],


        }

    },

    methods:{

        get(){

            this.loading = true

            return axios.get(route("api.sounds.sounds.show",{ id: this.id }),{ 
                params: { 
                    include: "categories,available",
                    appends: "image",
                    lang: null 
                } 
            }).then((res)=>{

                console.log(res.data)

                this.input = res.data.data

                this.loading = false

            })
                 
            

        },


        create(){


            return axios.post(route("api.sounds.sounds.store"),this.input).then((res)=>{
                
                this.$router.push({ name: "module.sounds.index" })

            })

        },


        update(){

         

            return axios.patch(route("api.sounds.sounds.update",{ id: this.id }),this.input).then((res)=>{

                console.log(res.data)

                this.$router.push({ name: "module.sounds.index" })

            })

        },

        is_provider(prov){

            return this.input.provider === prov

        },
    },


}
</script>

<style>

</style>