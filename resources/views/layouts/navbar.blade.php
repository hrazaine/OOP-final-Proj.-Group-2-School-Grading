 <!-- Start::Header -->
    <header class="app-header">
      <nav class="main-header" aria-label="Global">
        <div class="main-header-container !px-[0.85rem]">

          <div class="header-content-left">
            <!-- Start::header-element -->
            <div class="header-element">
              <div class="horizontal-logo">
                <a href="index.html" class="header-logo">
                  <img src="../assets/images/brand-logos/desktop-logo.png" alt="logo" class="desktop-logo">
                  <img src="../assets/images/brand-logos/toggle-logo.png" alt="logo" class="toggle-logo">
                  <img src="../assets/images/brand-logos/desktop-dark.png" alt="logo" class="desktop-dark">
                  <img src="../assets/images/brand-logos/toggle-dark.png" alt="logo" class="toggle-dark">
                  <img src="../assets/images/brand-logos/desktop-white.png" alt="logo" class="desktop-white">
                </a>
              </div>
            </div>
            <!-- End::header-element -->

            <!-- End::header-element -->
            <div class="header-element !items-center">
              <!-- Start::header-link -->
              <a aria-label="Hide Sidebar"
                class="sidemenu-toggle animated-arrow header-link  hor-toggle horizontal-navtoggle inline-flex items-center"
                href="javascript:void(0);"><i class="header-icon fe fe-align-left"></i></a>
              <div class="main-header-center hidden lg:block">
                <input
                  class="form-control placeholder:!text-headerprimecolor placeholder:opacity-70 placeholder:font-thin placeholder:text-sm"
                  placeholder="Search for anything..." type="search">
                <button class="btn"><i class="fa fa-search hidden md:block opacity-[0.5]"></i></button>
              </div>
              <!-- End::header-link -->
            </div>
          </div>
          <div class="header-content-right">

            <div class="header-element hs-dropdown search-dropdown ti-dropdown  lg:!hidden [--auto-close:inside]">
              <a
              href="javascript:void(0);" class="header-link dropdown-toggle" id="hs-dropdown-auto-close-inside"  data-bs-toggle="dropdown" aria-expanded="false"
             > <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960"
                  class="header-link-icon">
                  <path
                    d="M784-120 532-372q-30 24-69 38t-83 14q-109 0-184.5-75.5T120-580q0-109 75.5-184.5T380-840q109 0 184.5 75.5T640-580q0 44-14 83t-38 69l252 252-56 56ZM380-400q75 0 127.5-52.5T560-580q0-75-52.5-127.5T380-760q-75 0-127.5 52.5T200-580q0 75 52.5 127.5T380-400Z">
                  </path>
                </svg> </a> 

                <div class="hs-dropdown-menu ti-dropdown-menu hidden" aria-labelledby="hs-dropdown-auto-close-inside">
                  <div>
                    <div class="input-group w-full p-2"> <input type="text" class="form-control" placeholder="Search....">
                      <div class="ti-btn ti-btn-primary-full !mb-0"> <i class="fa fa-search" aria-hidden="true"></i> </div>
                    </div>
                  </div>
              </div>
            </div>

            <!-- start header country -->
            <div class="header-element  header-country hs-dropdown ti-dropdown" data-hs-dropdown-placement="bottom-right">

              <a href="javascript:void(0);" class="header-link dropdown-toggle" data-bs-auto-close="outside"
                data-bs-toggle="dropdown" aria-label="Country: Philippines" title="Philippines">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="flag-icon1" role="img" aria-label="Philippines flag">
                  <defs><clipPath id="philippines-flag-circle"><circle cx="256" cy="256" r="256"/></clipPath></defs>
                  <g clip-path="url(#philippines-flag-circle)">
                    <path fill="#0038a8" d="M0 0h512v256H0z"/>
                    <path fill="#ce1126" d="M0 256h512v256H0z"/>
                    <path fill="#fff" d="M0 0 330 256 0 512z"/>
                    <g fill="#fcd116">
                      <path d="m112 168 10 28 30 1-24 18 9 29-25-17-25 17 9-29-24-18 30-1z"/>
                      <path d="m112 284 10 28 30 1-24 18 9 29-25-17-25 17 9-29-24-18 30-1z"/>
                      <path d="m280 226 10 28 30 1-24 18 9 29-25-17-25 17 9-29-24-18 30-1z"/>
                      <path d="m146 226 5 17-5-3-5 3zm0 60 5-17-5 3-5-3zm-30-30 17-5-3 5 3 5zm60 0-17-5 3 5-3 5zm-51-21 15 9-6 1zm42 42-15-9 6-1zm0-42-15 9 6 1zm-42 42 15-9-6-1z"/>
                      <circle cx="146" cy="256" r="9"/>
                    </g>
                  </g>
                </svg>
              </a>

              <div class="hs-dropdown-menu ti-dropdown-menu min-w-[10rem] hidden !left-[-7rem] !-mt-2"
                aria-labelledby="dropdown-flag">
                <div class="ti-dropdown-divider divide-y divide-gray-200 dark:divide-white/10">
                  <div class="py-2 first:pt-0 last:pb-0">
                    <div class="ti-dropdown-item !p-[0.65rem] ">
                      <div class="flex items-center space-x-2 rtl:space-x-reverse w-full">
                        <div class="flex items-center rounded-full">
                          <img src="../assets/images/flags/french_flag.jpg" alt="flag-img"
                            class="h-[1.1875rem] w-[1.1875rem] rounded-full">
                        </div>
                        <div>
                          <p class="!text-[0.8125rem] font-medium">
                            French
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="ti-dropdown-item !p-[0.65rem]">
                      <div class="flex items-center space-x-2 rtl:space-x-reverse w-full">
                        <div class="flex items-center rounded-full">
                          <img src="../assets/images/flags/germany_flag.jpg" alt="flag-img"
                            class="h-[1.1875rem] w-[1.1875rem] rounded-full">
                        </div>
                        <div>
                          <p class="!text-[0.8125rem] font-medium">
                            German
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="ti-dropdown-item !p-[0.65rem]">
                      <div class="flex items-center space-x-2 rtl:space-x-reverse w-full">
                        <div class="flex items-center rounded-full">
                          <img src="../assets/images/flags/italy_flag.jpg" alt="flag-img"
                            class="h-[1.1875rem] w-[1.1875rem] rounded-full">
                        </div>
                        <div>
                          <p class="!text-[0.8125rem] font-medium">
                            Italian
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="ti-dropdown-item !p-[0.65rem]">
                      <div class="flex items-center space-x-2 rtl:space-x-reverse w-full">
                        <div class="flex items-center rounded-full">
                          <img src="../assets/images/flags/russia_flag.jpg" alt="flag-img"
                            class="h-[1.1875rem] w-[1.1875rem] rounded-full">
                        </div>
                        <div>
                          <p class="!text-[0.8125rem] font-medium">
                            Russian
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="ti-dropdown-item !p-[0.65rem]">
                      <div class="flex items-center space-x-2 rtl:space-x-reverse w-full">
                        <div class="flex items-center rounded-full">
                          <img src="../assets/images/flags/spain_flag.jpg" alt="flag-img"
                            class="h-[1.1875rem] w-[1.1875rem] rounded-full">
                        </div>
                        <div>
                          <p class="!text-[0.8125rem] font-medium">
                            Spanish
                          </p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- end header country -->

            <!-- light and dark theme -->
            <div class="header-element header-theme-mode hidden !items-center sm:block !py-[1rem] !px-[0.65rem]">
              <a aria-label="anchor"
                class="hs-dark-mode-active:hidden flex hs-dark-mode group flex-shrink-0 justify-center items-center gap-2  rounded-full font-medium transition-all text-xs dark:bg-bodybg dark:hover:bg-black/20 dark:text-white/70 dark:hover:text-white dark:focus:ring-white/10 dark:focus:ring-offset-white/10"
                href="javascript:;" data-hs-theme-click-value="dark">
                <svg xmlns="http://www.w3.org/2000/svg" class="header-link-icon" height="24" viewBox="0 -960 960 960"
                  width="24">
                  <path
                    d="M480-120q-150 0-255-105T120-480q0-150 105-255t255-105q14 0 27.5 1t26.5 3q-41 29-65.5 75.5T444-660q0 90 63 153t153 63q55 0 101-24.5t75-65.5q2 13 3 26.5t1 27.5q0 150-105 255T480-120Zm0-80q88 0 158-48.5T740-375q-20 5-40 8t-40 3q-123 0-209.5-86.5T364-660q0-20 3-40t8-40q-78 32-126.5 102T200-480q0 116 82 198t198 82Zm-10-270Z" />
                </svg>
              </a>
              <a aria-label="anchor"
                class="hs-dark-mode-active:flex hidden hs-dark-mode group flex-shrink-0 justify-center items-center gap-2  rounded-full font-medium text-defaulttextcolor  transition-all text-xs dark:bg-bodybg  dark:hover:bg-black/20 dark:text-white/70 dark:hover:text-white dark:focus:ring-white/10 dark:focus:ring-offset-white/10"
                href="javascript:;" data-hs-theme-click-value="light">
                <svg xmlns="http://www.w3.org/2000/svg" class="header-link-icon" fill="currentColor" height="24"
                  viewBox="0 -960 960 960" width="24">
                  <path
                    d="M480-360q50 0 85-35t35-85q0-50-35-85t-85-35q-50 0-85 35t-35 85q0 50 35 85t85 35Zm0 80q-83 0-141.5-58.5T280-480q0-83 58.5-141.5T480-680q83 0 141.5 58.5T680-480q0 83-58.5 141.5T480-280ZM200-440H40v-80h160v80Zm720 0H760v-80h160v80ZM440-760v-160h80v160h-80Zm0 720v-160h80v160h-80ZM256-650l-101-97 57-59 96 100-52 56Zm492 496-97-101 53-55 101 97-57 59Zm-98-550 97-101 59 57-100 96-56-52ZM154-212l101-97 55 53-97 101-59-57Zm326-268Z" />
                </svg>
              </a>
            </div>
            <!-- End light and dark theme -->

            <!-- Header task messages -->
            <div class="header-element py-[1rem] px-[0.65rem] notifications-dropdown header-notification hs-dropdown ti-dropdown !hidden md:!flex" data-hs-dropdown-placement="bottom-right">
              <button id="dropdown-cart" type="button" class="hs-dropdown-toggle relative ti-dropdown-toggle !p-0 !border-0 flex-shrink-0 !rounded-full !shadow-none align-middle text-xs" aria-label="Task messages, {{ $headerTaskCount }} assignments">
                <svg xmlns="http://www.w3.org/2000/svg" class="header-link-icon" height="24px" viewBox="0 0 24 24" width="24px" fill="currentColor" aria-hidden="true"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6zm-2 0-8 5-8-5h16zm0 12H4V8l8 5 8-5v10z"/></svg>
                @if ($headerTaskCount > 0)<span class="absolute -top-1 -right-2 min-w-5 h-5 px-1 rounded-full bg-danger text-white text-[10px] flex items-center justify-center">{{ $headerTaskCount }}</span>@endif
              </button>
              <div class="main-header-dropdown !-mt-2 !p-0 hs-dropdown-menu ti-dropdown-menu bg-white !w-[20rem] !border-0 border-defaultborder hidden !m-0" aria-labelledby="dropdown-cart">
                <div class="menu-header-content bg-primary text-white px-4 py-3">
                  <h6 class="mb-1 text-[.9375rem] font-semibold text-white">Task messages</h6>
                  <p class="mb-0 text-[.75rem] text-white opacity-[0.75]">{{ $headerTaskCount }} {{ \Illuminate\Support\Str::plural('assignment', $headerTaskCount) }} available</p>
                </div>
                <ul class="list-none mb-0" id="header-cart-items-scroll">
                  @forelse ($headerTasks as $task)
                    <li class="dropdown-item">
                      <a class="flex items-start gap-3 py-2" href="{{ auth()->user()->isStudent() ? route('student.assessments') : route('assessments.index', ['type' => 'assignment']) }}">
                        <span class="avatar avatar-md avatar-rounded flex-shrink-0 bg-primary text-white flex items-center justify-center"><i class="la la-file-alt text-[1.25rem]" aria-hidden="true"></i></span>
                        <span class="min-w-0"><strong class="block text-[.85rem] font-semibold text-defaulttextcolor">{{ $task->title }}</strong><span class="block text-[.75rem] desc">{{ $task->user?->name ?? 'Teacher' }} uploaded an assignment</span><span class="block text-[11px] mt-1">{{ $task->created_at?->diffForHumans() }}</span></span>
                      </a>
                    </li>
                  @empty
                    <li class="dropdown-item py-4 text-center text-sm text-textmuted">No assignments have been uploaded yet.</li>
                  @endforelse
                </ul>
                <div class="text-center dropdown-footer"><a href="{{ auth()->user()->isStudent() ? route('student.assessments') : route('assessments.index', ['type' => 'assignment']) }}" class="text-primary text-[.8125rem]">VIEW ASSIGNMENTS</a></div>
              </div>
            </div>
            {{-- Legacy template messages replaced by live assignment messages.
            <div
              class="header-element py-[1rem] px-[0.65rem] notifications-dropdown header-notification hs-dropdown ti-dropdown !hidden md:!flex"
              data-hs-dropdown-placement="bottom-right">
              <button id="dropdown-cart" type="button"
                class="hs-dropdown-toggle relative ti-dropdown-toggle !p-0 !border-0 flex-shrink-0  !rounded-full !shadow-none align-middle text-xs">
                <svg xmlns="http://www.w3.org/2000/svg" class="header-link-icon" height="24px" viewBox="0 0 24 24"
                  width="24px" fill="currentColor">
                  <path d="M0 0h24v24H0V0z" fill="none" />
                  <path
                    d="M22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6zm-2 0l-8 5-8-5h16zm0 12H4V8l8 5 8-5v10z" />
                </svg>
                <span
                  class="animate-slow-ping absolute inline-flex -top-[0.15rem] start-[16px] h-[10px] w-[10px] !rounded-full bg-danger/50 opacity-75"></span>
                <span class="pulse-danger"></span>
              </button>

              <div
                class="main-header-dropdown !-mt-2 !p-0 hs-dropdown-menu ti-dropdown-menu  bg-white !w-[20rem] !border-0 border-defaultborder hidden !m-0"
                aria-labelledby="dropdown-cart">
                <div class="menu-header-content bg-primary text-white">
                  <div class="flex items-center justify-between">
                    <h6 class="mb-0 text-[.9375rem] font-semibold text-white">Messages</h6>
                    <span class="badge !rounded-full bg-warning !text-[0.7rem] !font-medium text-black">Mark All Read</span>
                  </div>
                  <p class="dropdown-title-text subtext mb-0 text-white opacity-[0.6] pb-0 text-[0.75rem] ">You have 6
                    unread messages</p>
                </div>
                <div class="dropdown-divider dark:border-white/10"></div>
                <ul class="list-none mb-0" id="header-cart-items-scroll">
                  <li class="dropdown-item">
                    <div class="flex messages">
                      <span class="avatar avatar-md me-2 online avatar-rounded flex-shrink-0">
                        <img src="../assets/images/faces/12.jpg" alt="img">
                      </span>
                      <div>
                        <div class="flex">
                          <a href="chat.html">
                            <h6 class="mb-1 text-[0.9rem] font-medium text-defaulttextcolor">Petey Cruiser</h6>
                          </a>
                        </div>
                        <p class="mb-0 text-[0.75rem] desc">I'm sorry but i'm not sure how to help you with that......</p>
                        <p class="text-[11px] fonr-normal mb-0 text-start float-start ms-2 mt-2">Mar 15 3:55 PM</p>
                      </div>
                    </div>
                  </li>
                  <li class="dropdown-item">
                    <div class="flex messages">
                      <span class="avatar avatar-md me-2 online avatar-rounded flex-shrink-0">
                        <img src="../assets/images/faces/3.jpg" alt="img">
                      </span>
                      <div>
                        <div class="flex">
                          <a href="chat.html">
                            <h6 class="mb-1 text-[0.9rem] font-medium text-defaulttextcolor">Jimmy Changa</h6>
                          </a>
                        </div>
                        <p class="mb-0 text-[0.75rem] desc">All set ! Now, text-[11px] fonr-normal to get to you now......
                        </p>
                        <p class="text-[11px] fonr-normal mb-0 text-start float-start ms-2 mt-2">Mar 06 01:12 AM</p>
                      </div>
                    </div>
                  </li>
                  <li class="dropdown-item">
                    <div class="flex messages">
                      <span class="avatar avatar-md me-2 online avatar-rounded flex-shrink-0">
                        <img src="../assets/images/faces/5.jpg" alt="img">
                      </span>
                      <div>
                        <div class="flex">
                          <a href="chat.html">
                            <h6 class="mb-1 text-[0.9rem] font-medium text-defaulttextcolor">Graham Cracker</h6>
                          </a>
                        </div>
                        <p class="mb-0 text-[0.75rem] desc">Are you ready to pickup your Delivery...</p>
                        <p class="text-[11px] fonr-normal mb-0 text-start float-start ms-2 mt-2">Feb 25 10:35 AM</p>
                      </div>
                    </div>
                  </li>
                  <li class="dropdown-item">
                    <div class="flex messages">
                      <span class="avatar avatar-md me-2 online avatar-rounded flex-shrink-0">
                        <img src="../assets/images/faces/4.jpg" alt="img">
                      </span>
                      <div>
                        <div class="flex">
                          <a href="chat.html">
                            <h6 class="mb-1 text-[0.9rem] font-medium text-defaulttextcolor">Donatella Nobatti</h6>
                          </a>
                        </div>
                        <p class="mb-0 text-[0.75rem] desc">Here are some products ...</p>
                        <p class="text-[11px] fonr-normal mb-0 text-start float-start ms-2 mt-2">Feb 12 05:12 PM</p>
                      </div>
                    </div>
                  </li>
                  <li class="dropdown-item !rounded-bl-md !rounded-br-md">
                    <div class="flex messages">
                      <span class="avatar avatar-md me-2 online avatar-rounded flex-shrink-0">
                        <img src="../assets/images/faces/1.jpg" alt="img">
                      </span>
                      <div>
                        <div class="flex">
                          <a href="chat.html">
                            <h6 class="mb-1 text-[0.9rem] font-medium text-defaulttextcolor">Anne Fibbiyon</h6>
                          </a>
                        </div>
                        <p class="mb-0 text-[0.75rem] desc">I'm sorry but i'm not sure how...</p>
                        <p class="text-[11px] fonr-normal mb-0 text-start float-start ms-2 mt-2">Jan 29 03:16 PM</p>
                      </div>
                    </div>
                  </li>
                </ul>
                <div class="text-center !rounded-bl-md !rounded-br-md dropdown-footer">
                  <a href="chat.html" class="text-primary text-[.8125rem]">VIEW ALL</a>
                </div>
              </div>
            </div>
            <!--End Header Massage item  -->
            --}}

            <!-- Live assignment notifications -->
            <div class="header-element py-[1rem] px-[0.65rem] notifications-dropdown header-notification hs-dropdown ti-dropdown !hidden md:!flex" data-hs-dropdown-placement="bottom-right">
              <button id="dropdown-notification" type="button" class="hs-dropdown-toggle relative ti-dropdown-toggle !p-0 !border-0 flex-shrink-0 !rounded-full !shadow-none align-middle text-xs" aria-label="Assignment notifications, {{ $headerTaskCount }} assignments">
                <svg xmlns="http://www.w3.org/2000/svg" class="header-link-icon" height="24px" viewBox="0 0 24 24" width="24px" fill="currentColor" aria-hidden="true"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2zm6-6v-5c0-3.07-1.63-5.64-4.5-6.32V4a1.5 1.5 0 0 0-3 0v.68C7.64 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2zm-2 1H8v-6c0-2.48 1.51-4.5 4-4.5s4 2.02 4 4.5v6z"/></svg>
                @if ($headerTaskCount > 0)<span class="absolute -top-1 -right-2 min-w-5 h-5 px-1 rounded-full bg-danger text-white text-[10px] flex items-center justify-center">{{ $headerTaskCount }}</span>@endif
              </button>
              <div class="main-header-dropdown !-mt-2 !p-0 hs-dropdown-menu ti-dropdown-menu bg-white !w-[20rem] !border-0 border-defaultborder hidden !m-0" aria-labelledby="dropdown-notification">
                <div class="menu-header-content bg-primary text-white px-4 py-3">
                  <h6 class="mb-1 text-[.9375rem] font-semibold text-white">Task notifications</h6>
                  <p class="mb-0 text-[.75rem] text-white opacity-[0.75]">{{ $headerTaskCount }} {{ \Illuminate\Support\Str::plural('assignment', $headerTaskCount) }} posted</p>
                </div>
                <ul class="list-none mb-0" id="header-notification-scroll">
                  @forelse ($headerTasks as $task)
                    <li class="dropdown-item px-3">
                      <a class="flex items-center gap-3 py-2" href="{{ auth()->user()->isStudent() ? route('student.assessments') : route('assessments.index', ['type' => 'assignment']) }}">
                        <span class="avatar avatar-md avatar-rounded flex-shrink-0 bg-success text-white flex items-center justify-center"><i class="la la-file-alt text-[1.25rem]" aria-hidden="true"></i></span>
                        <span class="min-w-0"><strong class="block notification-label text-defaulttextcolor mb-1">New task uploaded: {{ $task->title }}</strong><span class="block notification-subtext">{{ $task->user?->name ?? 'Teacher' }} · {{ $task->created_at?->diffForHumans() }}</span>@if ($task->assessment_date)<span class="block notification-subtext">Due {{ $task->assessment_date->format('M j, Y') }}</span>@endif</span>
                      </a>
                    </li>
                  @empty
                    <li class="dropdown-item px-3 py-4 text-center text-sm text-textmuted">No task uploads yet.</li>
                  @endforelse
                </ul>
                <div class="text-center dropdown-footer"><a href="{{ auth()->user()->isStudent() ? route('student.assessments') : route('assessments.index', ['type' => 'assignment']) }}" class="text-primary fs-13">VIEW ASSIGNMENTS</a></div>
              </div>
            </div>
            {{-- Legacy template notifications replaced by live assignment updates.
            <div
              class="header-element py-[1rem] px-[0.65rem] notifications-dropdown header-notification hs-dropdown ti-dropdown !hidden md:!flex"
              data-hs-dropdown-placement="bottom-right">
              <button id="dropdown-notification" type="button"
                class="hs-dropdown-toggle relative ti-dropdown-toggle !p-0 !border-0 flex-shrink-0  !rounded-full !shadow-none align-middle text-xs">
                <svg xmlns="http://www.w3.org/2000/svg" class="header-link-icon" height="24px" viewBox="0 0 24 24"
                  width="24px" fill="currentColor">
                  <path d="M0 0h24v24H0V0z" fill="none" />
                  <path
                    d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2zm6-6v-5c0-3.07-1.63-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.64 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2zm-2 1H8v-6c0-2.48 1.51-4.5 4-4.5s4 2.02 4 4.5v6z" />
                </svg>
                <span class="flex absolute h-5 w-5 -top-[0.6rem] ltr:right-0 rtl:left-0  ltr:-mr-[0.6rem] rtl:-ml-1">
                  <span
                    class="animate-slow-ping absolute inline-flex top-[7px] -start-[1.4px] h-[10px] w-[10px] !rounded-full bg-success/50 opacity-75"></span>
                  <span class="pulse-success"></span>
              </button>
              <div
                class="main-header-dropdown !-mt-2 !p-0 hs-dropdown-menu ti-dropdown-menu  bg-white !w-[20rem] !border-0 border-defaultborder hidden !m-0"
                aria-labelledby="dropdown-notification">

                <div class="menu-header-content bg-primary text-white">
                  <div class="flex items-center justify-between">
                    <h6 class="mb-0 text-[.9375rem] font-semibold text-white">Notifications</h6>
                    <span class="badge !rounded-full bg-warning !text-[0.7rem] !font-medium text-black">Mark All Read</span>
                  </div>
                  <p class="dropdown-title-text subtext mb-0 text-white opacity-[0.6] pb-0 text-[0.75rem] ">You have 6
                    unread Notifications</p>
                </div>
                <div class="dropdown-divider"></div>
                <ul class="list-none mb-0" id="header-notification-scroll">
                  <li class="dropdown-item px-3">
                    <div class="flex items-center">
                      <span class="avatar avatar-md me-2 avatar-rounded flex-shrink-0 bg-pinkmain">
                        <i class="la la-file-alt text-[1.25rem]"></i>
                      </span>
                      <div class="ms-3">
                        <a href="mail.html">
                          <h5 class="notification-label text-defaulttextcolor mb-1">New files available</h5>
                        </a>
                        <div class="notification-subtext">10 hour ago</div>
                      </div>
                      <div class="ms-auto">
                        <a href="mail.html"><i class="las la-angle-right text-end text-muted icon rtl:rotate-180"></i></a>
                      </div>
                    </div>
                  </li>
                  <li class="dropdown-item px-3">
                    <div class="flex items-center">
                      <span class="avatar avatar-md me-2 avatar-rounded flex-shrink-0 bg-purplemain">
                        <i class="la la-gem text-[1.25rem]"></i>
                      </span>
                      <div class="ms-3">
                        <a href="mail.html">
                          <h5 class="notification-label text-defaulttextcolor mb-1">Updates Available</h5>
                        </a>
                        <div class="notification-subtext">2 days ago</div>
                      </div>
                      <div class="ms-auto">
                        <a href="mail.html"><i class="las la-angle-right text-end text-muted icon rtl:rotate-180"></i></a>
                      </div>
                    </div>
                  </li>
                  <li class="dropdown-item px-3">
                    <div class="flex items-center">
                      <span class="avatar avatar-md me-2 avatar-rounded flex-shrink-0 bg-success">
                        <i class="la la-shopping-basket text-[1.25rem]"></i>
                      </span>
                      <div class="ms-3">
                        <a href="mail.html">
                          <h5 class="notification-label text-defaulttextcolor mb-1">New Order Received</h5>
                        </a>
                        <div class="notification-subtext">1 hour ago</div>
                      </div>
                      <div class="ms-auto">
                        <a href="mail.html"><i class="las la-angle-right text-end text-muted icon rtl:rotate-180"></i></a>
                      </div>
                    </div>
                  </li>
                  <li class="dropdown-item px-3">
                    <div class="flex items-center">
                      <span class="avatar avatar-md me-2 avatar-rounded flex-shrink-0 bg-warning">
                        <i class="la la-envelope-open text-[1.25rem] text-fixed-white"></i>
                      </span>
                      <div class="ms-3">
                        <a href="mail.html">
                          <h5 class="notification-label text-defaulttextcolor mb-1">New review received</h5>
                        </a>
                        <div class="notification-subtext">1 day ago</div>
                      </div>
                      <div class="ms-auto">
                        <a href="mail.html"><i class="las la-angle-right text-end text-muted icon rtl:rotate-180"></i></a>
                      </div>
                    </div>
                  </li>
                  <li class="dropdown-item px-3">
                    <div class="flex items-center">
                      <span class="avatar avatar-md me-2 avatar-rounded flex-shrink-0 bg-danger">
                        <i class="la la-user-check text-[1.25rem]"></i>
                      </span>
                      <div class="ms-3">
                        <a href="mail.html">
                          <h5 class="notification-label text-defaulttextcolor mb-1">22 verified registrations</h5>
                        </a>
                        <div class="notification-subtext">2 hour ago</div>
                      </div>
                      <div class="ms-auto">
                        <a href="mail.html"><i class="las la-angle-right text-end text-muted icon rtl:rotate-180"></i></a>
                      </div>
                    </div>
                  </li>
                  <li class="dropdown-item px-3">
                    <div class="flex items-center !rounded-bl-md !rounded-br-md">
                      <span class="avatar avatar-md me-2 avatar-rounded flex-shrink-0 bg-primary">
                        <i class="la la-check-circle text-[1.25rem]"></i>
                      </span>
                      <div class="ms-3">
                        <a href="mail.html">
                          <h5 class="notification-label text-defaulttextcolor mb-1">Project has been approved</h5>
                        </a>
                        <div class="notification-subtext">4 hour ago</div>
                      </div>
                      <div class="ms-auto">
                        <a href="mail.html"><i class="las la-angle-right text-end text-muted icon rtl:rotate-180"></i></a>
                      </div>
                    </div>
                  </li>
                </ul>
                <div class="text-center !rounded-bl-md !rounded-br-md dropdown-footer">
                  <a href="mail.html" class="text-primary fs-13">VIEW ALL</a>
                </div>
              </div>
            </div>
            <!--End Header Notifictaion -->
            --}}

            <!-- Fullscreen -->
            <div class="header-element header-fullscreen py-[1rem] md:px-[0.65rem] px-2">
              <!-- Start::header-link -->
              <a aria-label="anchor" onclick="openFullscreen();" href="javascript:void(0);"
                class="inline-flex flex-shrink-0 justify-center items-center gap-2  !rounded-full font-medium dark:hover:bg-black/20 dark:text-textmuted dark:hover:text-white dark:focus:ring-white/10 dark:focus:ring-offset-white/10">
                <i class="bx bx-fullscreen full-screen-open header-link-icon"></i>
                <i class="bx bx-exit-fullscreen full-screen-close header-link-icon hidden"></i>
              </a>
              <!-- End::header-link -->
            </div>
            <!-- End Full screen -->

            <!-- Start::header-element -->
            <div class="header-element header-sidebar !hidden md:!flex">
              <!-- Start::header-link-->
              <a href="javascript:void(0);" class="header-link hs-dropdown-toggle" data-hs-overlay="#hs-overlay-chat">
                <svg xmlns="http://www.w3.org/2000/svg" class="header-link-icon" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <line x1="3" y1="12" x2="21" y2="12"></line>
                  <line x1="3" y1="6" x2="21" y2="6"></line>
                  <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
              </a>
              <!-- End::header-link-->
            </div>
            <!-- End::header-element -->

            <!-- Header Profile -->
            <div
              class="header-element md:!px-[0.5rem] px-2 hs-dropdown profile-dropdown !items-center ti-dropdown [--placement:bottom-left]">

              <button id="dropdown-profile" type="button"
                class="hs-dropdown-toggle ti-dropdown-toggle !gap-2 !p-0 flex-shrink-0 me-0 !rounded-full !shadow-none text-xs align-middle !border-0 !shadow-transparent ">
                <img class="inline-block rounded-full " src="../assets/images/faces/6.jpg" width="37" height="37"
                  alt="Image Description">
              </button>
              <div
                class="main-header-dropdown !-mt-2 !p-0 hs-dropdown-menu ti-dropdown-menu  bg-white  !border-0 border-defaultborder hidden !m-0"
                aria-labelledby="dropdown-profile">

                <ul class="dropdown-menu pt-0 header-profile-dropdown dropdown-menu-end main-profile-menu"
                  aria-labelledby="mainHeaderProfile">
                  <li>
                    <div class="main-header-profile bg-primary menu-header-content text-white">
                      <div class="my-auto">
                        <h6 class="mb-0 leading-none text-white">{{ auth()->user()->name }}</h6><span
                          class="text-[.6875rem] opacity-[0.7] leading-none">{{ ucfirst(auth()->user()->role) }}</span>
                      </div>
                    </div>
                  </li>
                  <li><a class="dropdown-item text-defaulttextcolor flex " href="profile.html"><i
                        class="bx bx-user-circle text-[1.125rem] me-2 opacity-[0.7]"></i>Profile</a></li>
                  <li><a class="dropdown-item text-defaulttextcolor flex " href="profile.html"><i
                        class="bx bx-cog text-[1.125rem] me-2 opacity-[0.7]"></i>Edit Profile </a></li>
                  <li><a class="dropdown-item text-defaulttextcolor flex  border-block-end" href="mail.html"><i
                        class="bx bxs-inbox text-[1.125rem] me-2 opacity-[0.7]"></i>Inbox</a></li>
                  <li><a class="dropdown-item text-defaulttextcolor flex " href="chat.html"><i
                        class="bx bx-envelope text-[1.125rem] me-2 opacity-[0.7]"></i>Messages</a></li>
                  <li><a class="dropdown-item text-defaulttextcolor flex  border-block-end" href="profile.html"><i
                        class="bx bx-slider-alt text-[1.125rem] me-2 opacity-[0.7]"></i>Account Settings</a></li>
                  <li>
                    <form method="POST" action="{{ route('logout') }}">
                      @csrf
                      <button type="submit" class="dropdown-item text-defaulttextcolor !rounded-bl-md !rounded-br-md flex w-full">
                        <i class="bx bx-log-out text-[1.125rem] me-2 opacity-[0.7]"></i>Log Out
                      </button>
                    </form>
                  </li>
                </ul>
              </div>
            </div>
            <!-- End Header Profile -->

            <!-- Switcher Icon -->
            <div class="header-element px-[0.48rem]">
              <button aria-label="button" type="button"
                class="hs-dropdown-toggle switcher-icon inline-flex flex-shrink-0 justify-center items-center gap-2  rounded-full font-medium  align-middle transition-all text-xs dark:text-white/70 dark:hover:text-white dark:focus:ring-white/10 dark:focus:ring-offset-white/10"
                data-hs-overlay="#hs-overlay-switcher">
                <svg xmlns="http://www.w3.org/2000/svg" class="header-link-icon animate-spin-slow" width="24" height="24"
                  viewBox="0 0 24 24">
                  <path
                    d="M12 16c2.206 0 4-1.794 4-4s-1.794-4-4-4-4 1.794-4 4 1.794 4 4 4zm0-6c1.084 0 2 .916 2 2s-.916 2-2 2-2-.916-2-2 .916-2 2-2z">
                  </path>
                  <path
                    d="m2.845 16.136 1 1.73c.531.917 1.809 1.261 2.73.73l.529-.306A8.1 8.1 0 0 0 9 19.402V20c0 1.103.897 2 2 2h2c1.103 0 2-.897 2-2v-.598a8.132 8.132 0 0 0 1.896-1.111l.529.306c.923.53 2.198.188 2.731-.731l.999-1.729a2.001 2.001 0 0 0-.731-2.732l-.505-.292a7.718 7.718 0 0 0 0-2.224l.505-.292a2.002 2.002 0 0 0 .731-2.732l-.999-1.729c-.531-.92-1.808-1.265-2.731-.732l-.529.306A8.1 8.1 0 0 0 15 4.598V4c0-1.103-.897-2-2-2h-2c-1.103 0-2 .897-2 2v.598a8.132 8.132 0 0 0-1.896 1.111l-.529-.306c-.924-.531-2.2-.187-2.731.732l-.999 1.729a2.001 2.001 0 0 0 .731 2.732l.505.292a7.683 7.683 0 0 0 0 2.223l-.505.292a2.003 2.003 0 0 0-.731 2.733zm3.326-2.758A5.703 5.703 0 0 1 6 12c0-.462.058-.926.17-1.378a.999.999 0 0 0-.47-1.108l-1.123-.65.998-1.729 1.145.662a.997.997 0 0 0 1.188-.142 6.071 6.071 0 0 1 2.384-1.399A1 1 0 0 0 11 5.3V4h2v1.3a1 1 0 0 0 .708.956 6.083 6.083 0 0 1 2.384 1.399.999.999 0 0 0 1.188.142l1.144-.661 1 1.729-1.124.649a1 1 0 0 0-.47 1.108c.112.452.17.916.17 1.378 0 .461-.058.925-.171 1.378a1 1 0 0 0 .471 1.108l1.123.649-.998 1.729-1.145-.661a.996.996 0 0 0-1.188.142 6.071 6.071 0 0 1-2.384 1.399A1 1 0 0 0 13 18.7l.002 1.3H11v-1.3a1 1 0 0 0-.708-.956 6.083 6.083 0 0 1-2.384-1.399.992.992 0 0 0-1.188-.141l-1.144.662-1-1.729 1.124-.651a1 1 0 0 0 .471-1.108z">
                  </path>
                </svg>
              </button>
            </div>
            <!-- Switcher Icon -->

            <!-- End::header-element -->
          </div>
        </div>
      </nav>
    </header>
    <!-- End::Header -->
