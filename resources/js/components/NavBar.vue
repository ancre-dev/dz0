  <template>
	     <v-list dense>

            <template v-for="(item, i) in navLinks">
                    <v-list-group 
                          :value="true"
                          :prepend-icon="item.icon"
                          v-if="item.children"
                          >
                              
                        <template v-slot:activator>
                        <v-list-item-title>{{item.title}}</v-list-item-title>
                              </template>
                          
                        <v-list-item
                              v-if="child.gate === undefined || $can(child.gate) || $can('*')"     
                              v-for="child in item.children"
                              :key="child.title"
                              :to="child.path"  
                              link
                            >
                              
                        <v-list-item-content>
                          {{item.gate}} <br />
                        {{ child.title }}</v-list-item-content>
                                            
                        </v-list-item>
                          
                    </v-list-group>


                <v-list-item v-else-if="item.gate === undefined || $can(item.gate) || $can('*')" :key="`item-${i}`" :to="item.path"link>
                              <v-list-item-action>
                                <v-icon>{{item.icon}}</v-icon>    
                              </v-list-item-action>
                              <v-list-item-content>{{ item.title }}</v-list-item-content>
                          </v-list-item>
                </template>
                        
          </v-list>

</template>
<script>
  export default {

    props : {

      navLinks : {
        type: Array,
      default: () => []
      }

    },

    data: () => ({

      //drawer: false,

      // menu : {
      //   header : "Reports", 
      //     items : [
      //       { path: '/instructorsreport', title: 'Totals by Person' },
      //               // { path: '/rangedetail', title: 'Total Count by Day' },
      //               // { path: '/canceled', title: 'Canceled' },
      //               //{ path: '/dailyreport', title: 'Daily Report' },
      //               { path: '/dailyreportrange', title: 'Totals by Date'},
      //               { path : '/pckgsales', title : 'Packages Sales by Source' },
      //               { path : 'componentslog', title : 'Rig Components Log' },
      //               { path : 'resourceslog', title : 'Purchases' }
      //             ]
      //           },
    })
  }
</script>