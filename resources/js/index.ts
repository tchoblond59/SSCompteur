import { definePlugin } from '@larahome/sdk'

export default definePlugin({
  id: 'tchoblond59/sscompteur',
  widgets: { energy: () => import('./Widgets/SSCompteur.vue') },
  pages: { Settings: () => import('./Pages/Settings.vue') },
})
