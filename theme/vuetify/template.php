<!DOCTYPE html>
<html>
<head>
  <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700,900" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/@mdi/font@4.x/css/materialdesignicons.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/vuetify@2.x/dist/vuetify.min.css" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, minimal-ui">
  <style>
    .nav-header {
        background: linear-gradient(to right, #087652 0%, #18741d 51%, #8BC34A 100%);
    }

    .text-d-none{
        display:none!important
    }

    [v-cloak] > * { display:none; }
    [v-cloak]::before {
      content: " ";
      position: absolute;
      margin: auto;
      top: 0;
      right: 0;
      bottom: 0;
      left: 0;
      width: 20px;
      height: 20px;
      background: url(/images/ajax-loader.gif);
      background-size: cover;
    }

  </style>
</head>
<body>
  <div id="app">
      <v-app v-cloak>
          <v-navigation-drawer
            v-model="drawer"
            :clipped="$vuetify.breakpoint.lgAndUp"
            app
          >
          <v-list-item>
              <v-list-item-content>
                  <v-list-item-title class="title">
                      Institución Educativa<br>Rural de Restrepo
                  </v-list-item-title>
                  <v-list-item-subtitle>
                      Sistema Académico
                  </v-list-item-subtitle>

                  <v-divider ></v-divider>

                  <v-list>
                    <!-- Menu Item -->
                    <v-list-item href="/" >
                      <v-list-item-icon>
                        <v-icon>mdi-view-dashboard</v-icon>
                      </v-list-item-icon>
                      <v-list-item-content>
                        <v-list-item-title>Mis Notas</v-list-item-title>
                      </v-list-item-content>
                    </v-list-item>

               </v-list>

              </v-list-item-content>
          </v-list-item>

        </v-navigation-drawer>

        <v-app-bar
              :clipped-left="$vuetify.breakpoint.lgAndUp"
              app
              class="nav-header"
              color="light-green darken-2"

              dark
            >
              <v-app-bar-nav-icon @click.stop="drawer = !drawer"></v-app-bar-nav-icon>

              <v-spacer></v-spacer>

              <v-toolbar-title
                style="width: 300px"
                class="ml-0 pl-4"
              >
                <span class="hidden-sm-and-down">Sistema Académico</span>
              </v-toolbar-title>

              <v-spacer></v-spacer>

              <v-btn href="/" icon large>
                <v-icon>mdi-account-box</v-icon>
              </v-btn>
              <v-btn href="<?php echo $linkEnd?>" icon large>
                <v-icon>mdi-exit-to-app</v-icon>
              </v-btn>

        </v-app-bar>

        <!-- Sizes content based upon application components -->
        <v-content>
          <v-container fluid>
            <?php if(isset($salida["content_main"])){ include($salida["content_main"]); } ?>
          </v-container>
        </v-content>

        <v-footer app></v-footer>
      </v-app>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/vue@2.x/dist/vue.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/vuetify@2.x/dist/vuetify.js"></script>
  <script>
      const app = new Vue({
        el: '#app',
        vuetify: new Vuetify(),
        data: {
            drawer: null,
        },
        methods: {
            logout() {
                alert('See u');
            }
        }
      });
  </script>
</body>
