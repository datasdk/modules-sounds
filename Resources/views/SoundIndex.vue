<template>
  <section>


    <div class="content-header">

        <h1>
          Podcast
          <small>Her er en oversigt over alle dine lydfiler</small>
        </h1>
        
        <v-btn color="primary" @click="goto('module.sounds.create')">Opret Podcast</v-btn>  

    </div>



    <v-card>

          <Table
            :headers="headers"  
            :route="route" 
            :table="table"  
            :include="include"
            :options="options"
            @categories="categories"
          >



            <template v-slot:item.url="{ item }">
              <div v-if="item.url">

                <v-btn 
                color="primary" 
                icon 
                @click="open_player(item)">

                  <v-icon v-html="icons.play"/>
                    
                </v-btn>

          
              </div>
            </template>

         
          
            <template v-slot:item.actions="{ item }">
              <div>
                
                <TableEdit
                :table="table"
                :id="item.id"
                @deleteItemConfirm="deleteItemConfirm"
                />

              </div>
            </template>
          

          </Table>


      </v-card>


  <v-dialog 
    v-model="showplayer"
    width="500"
  >

    <v-card v-if="current">

      <v-card-title v-text="current.name"/>

      <v-card-text v-html="current.description"/>

      <v-card-text>

        <audio controls autoplay class="w-100">
          <source :src="current.url" type="audio/mpeg">
        </audio>

      </v-card-text>

      <v-card-actions>

        <v-btn color="primary" @click="close_player()">Luk</v-btn>

      </v-card-actions>


    </v-card>

  </v-dialog>


  </section>
</template>


<script>


import TableIndex from "@/Mixins/TableIndex";


import { mdiArrowRightDropCircle } from '@mdi/js'

export default {
  
  mixins: [TableIndex],

  data(){

    return {

      table: "sounds",

      route: "sounds.sounds",
     

      
      showplayer: false,
      current: null,
      headers: [
          { text: 'Navn', value: 'name' },
          { text: 'Billede', value: 'images' },
          { text: 'url', value: 'url' },
          { text: 'kategorier', value: 'categories' },
         // { text: 'access', value: 'access' },   
          { text: 'dato', value: 'created_at' },    
          { text: '', value: 'actions' },
      ],

      icons:{
        play: mdiArrowRightDropCircle
      },

      include: "categories",

      options: ["categories","memberships"]
       
      
    }
    
  },

  methods:{



    open_player(url){

      this.showplayer = true
      this.current = url

    },

    close_player(){

      this.showplayer = false
      this.current = null

    },

    categories(val){

      console.log(val)


    }


  },




}

</script>

<style>

</style>