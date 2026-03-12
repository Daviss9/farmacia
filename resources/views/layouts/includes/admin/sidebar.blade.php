@php
    $links = 
    [
         [
         'name' => 'Dashboard',
         'icon' => 'fa-solid fa-gauge',
         // 'href' => route('admin.dashboard'),
         'href' => '#',
         'active' => request()->routeIs('admin.dashboard'),
         ],

         [
            'header' =>'Menu Principal'
         ],
         
         
         [
         'name' => 'Almacen',
         'icon' => 'fa-solid fa-warehouse',
         'href' => '#',
         'active' => request()->routeIs(['admin.products.*','admin.categorias.*','admin.catalogos.*','admin.wharehouses.*']),
               'submenu' => 
                     [
                        [
                           'name' => 'Almacenes',
                           'href' => '#',
                           // 'href' => route('admin.wharehouses.index'),
                           'active' => request()->routeIs('admin.wharehouses.*'),
                        ],
                        [
                           'name' => 'Catalogo DIGEMID',
                           'href' => route('admin.catalogos.index'),
                           'active' => request()->routeIs('admin.catalogos.*'),
                        ],
                        [
                           'name' => 'Categorias',
                           'href' => route('admin.categorias.index'),
                           'active' => request()->routeIs('admin.categorias.*'),
                        ],
                        [
                           'name' => 'Productos',
                           'href' => route('admin.productos.index'),
                           'active' => request()->routeIs('admin.productos.*'),
                        ],
                     ]
         ],
         [
         'name' => 'Compras',
         'icon' => 'fa-solid fa-cart-shopping',
         'href' => '#',
         'active' => request()->routeIs(['admin.suppliers.*','admin.purchase_orders.*','admin.purchases.*']),
               'submenu' => 
                     [
                        [
                           'name' => 'Proveedores',
                           'href' => '#',
                           // 'href' => route('admin.suppliers.index'),
                           'active' => request()->routeIs('admin.suppliers.*'),
                        ],
                        [
                           'name' => 'Ordenes de Compra',
                           'href' => '#',
                           // 'href' => route('admin.purchase_orders.index'),
                           'active' => request()->routeIs('admin.purchase_orders.*'),
                        ],
                        [
                           'name' => 'Compras',
                           'href' => '#',
                           // 'href' => route('admin.purchases.index'),
                           'active' => request()->routeIs('admin.purchases.*'),
                        ],
                     ]
         ],
         [
         'name' => 'Ventas',
         'icon' => 'fa-solid fa-sack-dollar',
         'href' => '#',
         'active' => request()->routeIs(['admin.customers.*','admin.quotes.*','admin.sales.*']),
               'submenu' => 
                     [
                        [
                           'name' => 'Cotizaciones',
                           'href' => '#',
                           // 'href' => route('admin.quotes.index'),
                           'active' => request()->routeIs('admin.quotes.*'),
                        ],
                        [
                           'name' => 'Clientes',
                           'href' => '#',
                           'active' => request()->routeIs('admin.customers.*'),
                        ],
                     ]
         ],
    ]
@endphp

<aside id="logo-sidebar" class="fixed top-0 left-0 z-40 w-64 h-screen pt-20 transition-transform -translate-x-full bg-white border-r border-gray-200 sm:translate-x-0 dark:bg-gray-800 dark:border-gray-700" aria-label="Sidebar">
   <div class="h-full px-3 pb-4 overflow-y-auto bg-white dark:bg-gray-800">
      <ul class="space-y-2 font-medium">
         @foreach($links as $link)
         <li>
            @isset($link['header'])
                <div class="px-2 py-2 text-sm  text-gray-500 font-semibold uppercase">
                  {{$link['header']}}
                </div>
                @else
                  @isset($link['submenu'])
                        <button type="button" class="flex items-center w-full p-2 text-base text-gray-900 transition duration-75 
                        rounded-lg group hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700" 
                        aria-controls={{$link['name']}} data-collapse-toggle={{$link['name']}}>
                           <span class="w-6 h-6 inline-flex justify-center items-center text-gray-500">
                           <i class="{{$link['icon']}}"></i>
                           </span>
                           <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap">{{$link['name']}}</span>
                           <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                              <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                           </svg>
                        </button>
                        <ul id={{$link['name']}} class="hidden py-2 space-y-2">
                           @foreach($link['submenu'] as $submenu)
                              <li>
                                 <a href="{{$submenu['href']}}" 
                                 class="flex items-center w-full p-2 text-gray-900 transition duration-75 rounded-lg pl-11 group
                                  hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700">{{$submenu['name']}}</a>
                              </li> 
                           @endforeach
                        </ul>
                  @else
                  <a href="{{$link['href']}}" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group {{$link['active'] ? 'bg-orange-400' : ''}}">
                  <span class="w-6 h-6 inline-flex justify-center items-center text-gray-500">
                  <i class="{{$link['icon']}}"></i>
                  </span>
                  <span class="ms-3">{{$link['name']}}</span>
                  </a>   
                  @endisset
            @endisset
            
         </li>
         @endforeach
      </ul>
   </div>
</aside>

