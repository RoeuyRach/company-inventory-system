<x-app-layout>

    <div class="p-1 sm:p-2">

        <div class="max-w-7xl mx-auto space-y-4">



            <!-- Compact Header Panel -->

            <div class="bg-white rounded-2xl border border-stone-200/60 shadow-xs p-5 transition-all">

                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">

                    <div>

                        <h1 class="text-lg font-bold text-[#252422] tracking-tight">

                            Inventory Management System

                        </h1>

                        <p class="text-xs text-[#9a9a9a] font-medium mt-0.5">

                            Real-time asset monitoring and strategic tracking workspace

                        </p>

                    </div>



                    <div class="bg-stone-50 rounded-xl px-4 py-2 border border-stone-200/60 flex items-center gap-4 sm:text-right shadow-inner">

                        <span class="text-[10px] font-bold text-[#66615b] uppercase tracking-widest">

                            Total Assets

                        </span>

                        <h2 class="text-2xl font-black text-[#252422] tracking-tight">

                            {{ number_format($metrics['total_pool']) }}

                        </h2>

                    </div>

                </div>

            </div>



            <!-- Premium KPI Cards Grid -->

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

                <!-- In Use -->

                <div class="bg-white border border-stone-200/60 rounded-2xl p-4 shadow-xs flex items-center justify-between hover:-translate-y-1 hover:shadow-md transition-all duration-300 ease-out cursor-pointer group">

                    <div>

                        <p class="text-[10px] font-bold text-[#9a9a9a] uppercase tracking-widest">In Use</p>

                        <h3 class="text-xl font-bold text-[#252422] mt-1 tracking-tight">{{ $metrics['in_use_centers'] }}</h3>

                    </div>

                    <div class="p-2.5 bg-[#f3f9f5] rounded-xl text-[#7ac29a] group-hover:scale-105 transition-transform duration-200 border border-[#7ac29a]/10">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>

                    </div>

                </div>



                <!-- Storage -->

                <div class="bg-white border border-stone-200/60 rounded-2xl p-4 shadow-xs flex items-center justify-between hover:-translate-y-1 hover:shadow-md transition-all duration-300 ease-out cursor-pointer group">

                    <div>

                        <p class="text-[10px] font-bold text-[#9a9a9a] uppercase tracking-widest">Storage</p>

                        <h3 class="text-xl font-bold text-[#252422] mt-1 tracking-tight">{{ $metrics['stock_ok'] }}</h3>

                    </div>

                    <div class="p-2.5 bg-[#e8f9fc] rounded-xl text-[#23ccef] group-hover:scale-105 transition-transform duration-200 border border-[#23ccef]/10">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>

                    </div>

                </div>



                <!-- Donated -->

                <div class="bg-white border border-stone-200/60 rounded-2xl p-4 shadow-xs flex items-center justify-between hover:-translate-y-1 hover:shadow-md transition-all duration-300 ease-out cursor-pointer group">

                    <div>

                        <p class="text-[10px] font-bold text-[#9a9a9a] uppercase tracking-widest">Donated</p>

                        <h3 class="text-xl font-bold text-[#252422] mt-1 tracking-tight">{{ $metrics['others_donated'] }}</h3>

                    </div>

                    <div class="p-2.5 bg-[#fef9ec] rounded-xl text-[#f3bb45] group-hover:scale-105 transition-transform duration-200 border border-[#f3bb45]/10">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"></path></svg>

                    </div>

                </div>



                <!-- Broken -->

                <div class="bg-white border border-stone-200/60 rounded-2xl p-4 shadow-xs flex items-center justify-between hover:-translate-y-1 hover:shadow-md transition-all duration-300 ease-out cursor-pointer group">

                    <div>

                        <p class="text-[10px] font-bold text-[#9a9a9a] uppercase tracking-widest">Broken</p>

                        <h3 class="text-xl font-bold text-[#252422] mt-1 tracking-tight">{{ $metrics['broken_parts'] }}</h3>

                    </div>

                    <div class="p-2.5 bg-[#fdf2ee] rounded-xl text-[#ef8157] group-hover:scale-105 transition-transform duration-200 border border-[#ef8157]/10">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>

                    </div>

                </div>



                <!-- Repair -->

                <div class="bg-white border border-stone-200/60 rounded-xl p-3.5 shadow-sm flex items-center justify-between hover:-translate-y-1 hover:shadow-md transition-all duration-300 cursor-pointer">

                    <div>

                        <p class="text-[11px] font-medium text-[#9a9a9a] uppercase tracking-wider">Repair</p>

                        <h3 class="text-lg font-bold text-[#252422] mt-0.5">{{ $metrics['repair'] }}</h3>

                    </div>

                    <div class="p-2 bg-[#eef6ff] rounded-lg text-[#3b82f6]">

                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a4 4 0 01-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 005.4-5.4l-2.2 2.2-3.2-3.2 2.3-2.4z"/>

                        </svg>

                    </div>

                </div>

                <!-- Teachers -->

                <div class="bg-white border border-stone-200/60 rounded-xl p-3.5 shadow-sm flex items-center justify-between hover:-translate-y-1 hover:shadow-md transition-all duration-300 cursor-pointer">

                    <div>

                        <p class="text-[11px] font-medium text-[#9a9a9a] uppercase tracking-wider">Teachers</p>

                        <h3 class="text-lg font-bold text-[#252422] mt-0.5">{{ $metrics['teachers'] }}</h3>

                    </div>

                    <div class="p-2 bg-[#f3f0ff] rounded-lg text-[#8b5cf6]">

                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14c2.761 0 5-2.239 5-5S14.761 4 12 4 7 6.239 7 9s2.239 5 5 5zm0 2c-3.314 0-6 2.015-6 4.5V22h12v-1.5c0-2.485-2.686-4.5-6-4.5z"/>

                        </svg>

                    </div>

                </div>

            </div>



            <!-- Balanced Charts Section -->

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

               

                <!-- Assets by Center Card -->

                <div class="lg:col-span-2 bg-white border border-stone-200/60 rounded-2xl p-5 shadow-xs flex flex-col justify-between">

                    <div class="flex justify-between items-center mb-4">

                        <h3 class="font-bold text-[11px] text-[#66615b] uppercase tracking-widest">

                            Assets by Center

                        </h3>

                        <span class="text-[10px] font-bold px-2.5 py-0.5 bg-stone-100 text-[#66615b] border border-stone-200/40 rounded-full">

                            Top 10 Nodes

                        </span>

                    </div>

                    <!-- Div Target Container instead of canvas -->

                    <div id="centerChart"></div>

                </div>



                <!-- Status Distribution Card -->

                <div class="bg-white border border-stone-200/60 rounded-2xl p-5 shadow-xs flex flex-col justify-between">

                    <div class="mb-3">

                        <h3 class="font-bold text-[11px] text-[#66615b] uppercase tracking-widest">

                            Status Distribution

                        </h3>

                    </div>

                    <!-- Div Target Container instead of canvas -->

                    <div id="statusChart"></div>

                </div>

            </div>



        </div>

    </div>



    <!-- Swap to ApexCharts CDN -->

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>



    <script>

    window.apexCenterChart = null;

    window.apexStatusChart = null;



    function initInventoryCharts() {

        const centerDiv = document.getElementById('centerChart');

        const statusDiv = document.getElementById('statusChart');

       

        if (!centerDiv || !statusDiv) return;



        // Clean up active SVG instances

        if (window.apexCenterChart) { window.apexCenterChart.destroy(); }

        if (window.apexStatusChart) { window.apexStatusChart.destroy(); }

       

        centerDiv.innerHTML = "";

        statusDiv.innerHTML = "";



        const topCentersData = @json($centers->sortByDesc('laptops_count')->values());

        const systemMetrics = @json($metrics);



        // 1. Assets by Center Options (Bar Chart)

        const barOptions = {

            series: [{

                name: 'Assets',

                data: topCentersData.map(item => item.laptops_count || 0)

            }],

            chart: {

                type: 'bar',

                height: 350,

                toolbar: { show: false },

                animations: {

                    enabled: true,

                    easing: 'easeinout',

                    speed: 1200 // Beautiful unhurried draw speed

                }

            },

            colors: ['#23ccef'],

            plotOptions: {

                bar: {

                    borderRadius: 4,

                    columnWidth: '45%'

                }

            },

            dataLabels: { enabled: false },

            xaxis: {

                categories: topCentersData.map(item => item.code || 'N/A'),

                labels: { style: { colors: '#66615b', fontSize: '10px' } }

            },

            yaxis: {

                labels: { style: { colors: '#9a9a9a', fontSize: '10px' } }

            },

            grid: { borderColor: '#ecebe6' }

        };



        // 2. Status Distribution Options (Donut Chart)

        const donutOptions = {

            series: [

                parseInt(systemMetrics.in_use_centers) || 0,

                parseInt(systemMetrics.stock_ok) || 0,

                parseInt(systemMetrics.broken_parts) || 0,

                parseInt(systemMetrics.others_donated) || 0,

                parseInt(systemMetrics.repair) || 0,

                parseInt(systemMetrics.teachers) || 0

            ],

            chart: {

                type: 'donut',

                height: 380,

                animations: {

                    enabled: true,

                    easing: 'easeinout',

                    speed: 1500

                }

            },

            labels: ['In Use', 'Storage', 'Broken', 'Donated', 'Repair', 'Teachers'],

            colors: ['#7ac29a', '#23ccef', '#ef8157', '#f3bb45', '#3b82f6', '#8b5cf6'],

            stroke: { colors: ['#ffffff'], width: 2 },

            legend: {

                position: 'bottom',

                fontSize: '10px',

                labels: { colors: '#66615b' },

                markers: { radius: 12 }

            },

            plotOptions: {

                pie: {

                    donut: {

                        size: '70%'

                    }

                }

            }

        };



        // Render charts cleanly

        window.apexCenterChart = new ApexCharts(centerDiv, barOptions);

        window.apexCenterChart.render();



        window.apexStatusChart = new ApexCharts(statusDiv, donutOptions);

        window.apexStatusChart.render();

    }



    // Bind to all potential page layout states flawlessly

    document.addEventListener("DOMContentLoaded", initInventoryCharts);

    document.addEventListener("turbo:load", initInventoryCharts);

    document.addEventListener("livewire:navigated", initInventoryCharts);

    </script>

</x-app-layout>