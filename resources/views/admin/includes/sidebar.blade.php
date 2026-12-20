<aside class="sidebar" id="sidebar">

    {{-- Brand --}}
    <div class="sidebar-brand">
        <div class="brand-icon">
            <i class="bi bi-heart-pulse-fill"></i>
        </div>
        <span class="brand-text">Green Care</span>
    </div>

    {{-- Navigation --}}
    <nav class="sidebar-nav">

        {{-- Dashboard --}}
        <div class="nav-label">الرئيسية</div>
        <ul>
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}"
                    class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-speedometer2"></i>
                    <span>لوحة التحكم</span>
                </a>
            </li>
        </ul>

        {{-- Users --}}
        <div class="nav-label">المستخدمون</div>
        <ul>
            @can('user-table')
            <li class="nav-item">
                <a href="{{ route('admin.users.index') }}"
                    class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-people"></i>
                    <span>المستخدمون</span>
                </a>
            </li>
            @endcan
        </ul>

        {{-- Banners --}}
        <div class="nav-label">البنرات</div>
        <ul>
            @can('banner-table')
            <li class="nav-item">
                <a href="{{ route('admin.banners.index', ['section' => 'home']) }}"
                    class="nav-link {{ request()->routeIs('admin.banners.*') && request('section') !== 'store' ? 'active' : '' }}">
                    <i class="nav-icon bi bi-image"></i>
                    <span>بنر الرئيسية</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.banners.index', ['section' => 'store']) }}"
                    class="nav-link {{ request()->routeIs('admin.banners.*') && request('section') === 'store' ? 'active' : '' }}">
                    <i class="nav-icon bi bi-images"></i>
                    <span>بنر المتجر</span>
                </a>
            </li>
            @endcan
        </ul>

        {{-- Store --}}
        <div class="nav-label">المتجر الإلكتروني</div>
        <ul>
            @can('vendor-table')
            <li class="nav-item">
                <a href="{{ route('admin.vendors.index') }}"
                    class="nav-link {{ request()->routeIs('admin.vendors.*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-shop"></i>
                    <span>المتاجر</span>
                </a>
            </li>
            @endcan
            @can('store-category-table')
            <li class="nav-item">
                <a href="{{ route('admin.store.categories.index') }}"
                    class="nav-link {{ request()->routeIs('admin.store.categories.*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-grid"></i>
                    <span>التصنيفات</span>
                </a>
            </li>
            @endcan
            @can('product-table')
            <li class="nav-item">
                <a href="{{ route('admin.store.products.index') }}"
                    class="nav-link {{ request()->routeIs('admin.store.products.*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-box-seam"></i>
                    <span>المنتجات</span>
                </a>
            </li>
            @endcan
            @can('delivery-zone-table')
            <li class="nav-item">
                <a href="{{ route('admin.delivery-zones.index') }}"
                    class="nav-link {{ request()->routeIs('admin.delivery-zones.*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-geo-alt"></i>
                    <span>مناطق التوصيل</span>
                </a>
            </li>
            @endcan
            @can('order-table')
            <li class="nav-item">
                <a href="{{ route('admin.orders.index') }}"
                    class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-bag-check"></i>
                    <span>الطلبات</span>
                </a>
            </li>
            @endcan
        </ul>

        {{-- Home Healthcare --}}
        <div class="nav-label">رعاية صحية منزلية</div>
        <ul>
            {{-- Nursing --}}
            @canany(['nursing-type-table', 'nursing-request-table'])
            <li class="nav-item has-submenu {{ request()->routeIs('admin.nursing.*') ? 'open' : '' }}">
                <a href="#" class="nav-link submenu-toggle">
                    <i class="nav-icon bi bi-person-badge"></i>
                    <span>طلب تمريض</span>
                    <i class="bi bi-chevron-down ms-auto submenu-arrow"></i>
                </a>
                <ul class="submenu">
                    @can('nursing-type-table')
                    <li>
                        <a href="{{ route('admin.nursing.types') }}"
                            class="nav-link {{ request()->routeIs('admin.nursing.types*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-list-ul"></i>
                            <span>أنواع الخدمة</span>
                        </a>
                    </li>
                    @endcan
                    @can('nursing-request-table')
                    <li>
                        <a href="{{ route('admin.nursing.requests') }}"
                            class="nav-link {{ request()->routeIs('admin.nursing.requests*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-clipboard2-pulse"></i>
                            <span>الطلبات</span>
                        </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcanany

            {{-- Bathing --}}
            @canany(['bathing-table', 'bathing-card-table', 'bathing-request-table'])
            <li class="nav-item has-submenu {{ request()->routeIs('admin.bathing.*') ? 'open' : '' }}">
                <a href="#" class="nav-link submenu-toggle">
                    <i class="nav-icon bi bi-droplet"></i>
                    <span>طلب استحمام</span>
                    <i class="bi bi-chevron-down ms-auto submenu-arrow"></i>
                </a>
                <ul class="submenu">
                    @can('bathing-table')
                    <li>
                        <a href="{{ route('admin.bathing.pos') }}"
                            class="nav-link {{ request()->routeIs('admin.bathing.pos*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-shop"></i>
                            <span>نقاط البيع</span>
                        </a>
                    </li>
                    @endcan
                    @can('bathing-card-table')
                    <li>
                        <a href="{{ route('admin.bathing.cards') }}"
                            class="nav-link {{ request()->routeIs('admin.bathing.cards*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-credit-card-2-front"></i>
                            <span>البطاقات</span>
                        </a>
                    </li>
                    @endcan
                    @can('bathing-request-table')
                    <li>
                        <a href="{{ route('admin.bathing.requests') }}"
                            class="nav-link {{ request()->routeIs('admin.bathing.requests*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-clipboard2-pulse"></i>
                            <span>الطلبات</span>
                        </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcanany

            {{-- Care --}}
            @canany(['care-service-table', 'care-request-table'])
            <li class="nav-item has-submenu {{ request()->routeIs('admin.care.*') ? 'open' : '' }}">
                <a href="#" class="nav-link submenu-toggle">
                    <i class="nav-icon bi bi-heart-pulse"></i>
                    <span>طلب رعاية</span>
                    <i class="bi bi-chevron-down ms-auto submenu-arrow"></i>
                </a>
                <ul class="submenu">
                    @can('care-service-table')
                    <li>
                        <a href="{{ route('admin.care.services') }}"
                            class="nav-link {{ request()->routeIs('admin.care.services*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-list-ul"></i>
                            <span>الخدمات</span>
                        </a>
                    </li>
                    @endcan
                    @can('care-request-table')
                    <li>
                        <a href="{{ route('admin.care.requests') }}"
                            class="nav-link {{ request()->routeIs('admin.care.requests*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-clipboard2-pulse"></i>
                            <span>الطلبات</span>
                        </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcanany

            {{-- Lab --}}
            @canany(['lab-category-table', 'lab-test-table', 'lab-request-table', 'lab-staff-table'])
            <li class="nav-item has-submenu {{ request()->routeIs('admin.lab.*') ? 'open' : '' }}">
                <a href="#" class="nav-link submenu-toggle">
                    <i class="nav-icon bi bi-eyedropper"></i>
                    <span>المختبر</span>
                    <i class="bi bi-chevron-down ms-auto submenu-arrow"></i>
                </a>
                <ul class="submenu">
                    @can('lab-category-table')
                    <li>
                        <a href="{{ route('admin.lab.categories') }}"
                            class="nav-link {{ request()->routeIs('admin.lab.categories*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-folder2"></i>
                            <span>الفئات</span>
                        </a>
                    </li>
                    @endcan
                    @can('lab-test-table')
                    <li>
                        <a href="{{ route('admin.lab.tests') }}"
                            class="nav-link {{ request()->routeIs('admin.lab.tests*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-list-ul"></i>
                            <span>الفحوصات</span>
                        </a>
                    </li>
                    @endcan
                    @can('lab-request-table')
                    <li>
                        <a href="{{ route('admin.lab.requests') }}"
                            class="nav-link {{ request()->routeIs('admin.lab.requests*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-clipboard2-pulse"></i>
                            <span>الطلبات</span>
                        </a>
                    </li>
                    @endcan
                    @can('lab-staff-table')
                    <li>
                        <a href="{{ route('admin.lab.staff.index') }}"
                            class="nav-link {{ request()->routeIs('admin.lab.staff*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-person-badge"></i>
                            <span>حسابات لوحة المختبر</span>
                        </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcanany

            {{-- Xray --}}
            @canany(['xray-category-table', 'xray-test-table', 'xray-request-table'])
            <li class="nav-item has-submenu {{ request()->routeIs('admin.xray.*') ? 'open' : '' }}">
                <a href="#" class="nav-link submenu-toggle">
                    <i class="nav-icon bi bi-radioactive"></i>
                    <span>أشعة منزلية</span>
                    <i class="bi bi-chevron-down ms-auto submenu-arrow"></i>
                </a>
                <ul class="submenu">
                    @can('xray-category-table')
                    <li>
                        <a href="{{ route('admin.xray.categories') }}"
                            class="nav-link {{ request()->routeIs('admin.xray.categories*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-folder2"></i>
                            <span>الفئات</span>
                        </a>
                    </li>
                    @endcan
                    @can('xray-test-table')
                    <li>
                        <a href="{{ route('admin.xray.tests') }}"
                            class="nav-link {{ request()->routeIs('admin.xray.tests*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-list-ul"></i>
                            <span>الأشعة</span>
                        </a>
                    </li>
                    @endcan
                    @can('xray-request-table')
                    <li>
                        <a href="{{ route('admin.xray.requests') }}"
                            class="nav-link {{ request()->routeIs('admin.xray.requests*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-clipboard2-pulse"></i>
                            <span>الطلبات</span>
                        </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcanany
        </ul>

        {{-- Medical Services --}}
        <div class="nav-label">خدمات طبية منزلية</div>
        <ul>
            {{-- Doctors --}}
            @canany(['doctor-table', 'doctor-booking-table'])
            <li class="nav-item has-submenu {{ request()->routeIs('admin.doctors.*') || request()->routeIs('admin.doctor-bookings.*') ? 'open' : '' }}">
                <a href="#" class="nav-link submenu-toggle">
                    <i class="nav-icon bi bi-person-vcard"></i>
                    <span>الأطباء</span>
                    <i class="bi bi-chevron-down ms-auto submenu-arrow"></i>
                </a>
                <ul class="submenu">
                    @can('doctor-table')
                    <li>
                        <a href="{{ route('admin.doctors.index') }}"
                            class="nav-link {{ request()->routeIs('admin.doctors.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-list-ul"></i>
                            <span>قائمة الأطباء</span>
                        </a>
                    </li>
                    @endcan
                    @can('doctor-booking-table')
                    <li>
                        <a href="{{ route('admin.doctor-bookings.index') }}"
                            class="nav-link {{ request()->routeIs('admin.doctor-bookings.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-calendar-check"></i>
                            <span>الحجوزات</span>
                        </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcanany

            {{-- Nutrition --}}
            @can('nutrition-table')
            <li class="nav-item">
                <a href="{{ route('admin.nutrition.index') }}"
                    class="nav-link {{ request()->routeIs('admin.nutrition.*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-apple"></i>
                    <span>طلبات التغذية</span>
                </a>
            </li>
            @endcan

            {{-- Patient Transfer --}}
            @canany(['transfer-table', 'display-note-table'])
            <li class="nav-item has-submenu {{ request()->routeIs('admin.transfers.*') ? 'open' : '' }}">
                <a href="#" class="nav-link submenu-toggle">
                    <i class="nav-icon bi bi-truck-front"></i>
                    <span>نقل المرضى</span>
                    <i class="bi bi-chevron-down ms-auto submenu-arrow"></i>
                </a>
                <ul class="submenu">
                    @can('transfer-table')
                    <li>
                        <a href="{{ route('admin.transfers.index') }}"
                            class="nav-link {{ request()->routeIs('admin.transfers.index') || request()->routeIs('admin.transfers.show') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-clipboard2-pulse"></i>
                            <span>الطلبات</span>
                        </a>
                    </li>
                    @endcan
                    @can('display-note-table')
                    <li>
                        <a href="{{ route('admin.transfers.note.edit') }}"
                            class="nav-link {{ request()->routeIs('admin.transfers.note*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-sticky"></i>
                            <span>الملاحظة التوضيحية</span>
                        </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcanany
        </ul>

        {{-- Content --}}
        <div class="nav-label">المحتوى</div>
        <ul>
            @can('article-table')
            <li class="nav-item">
                <a href="{{ route('admin.articles.index') }}"
                    class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-newspaper"></i>
                    <span>المقالات</span>
                </a>
            </li>
            @endcan

            {{-- Mothers Forum --}}
            @canany(['forum-category-table', 'forum-sub-category-table', 'forum-post-table'])
            <li class="nav-item has-submenu {{ request()->routeIs('admin.forum.*') ? 'open' : '' }}">
                <a href="#" class="nav-link submenu-toggle">
                    <i class="nav-icon bi bi-chat-heart"></i>
                    <span>منتدى الأمهات</span>
                    <i class="bi bi-chevron-down ms-auto submenu-arrow"></i>
                </a>
                <ul class="submenu">
                    @can('forum-category-table')
                    <li>
                        <a href="{{ route('admin.forum.categories') }}"
                            class="nav-link {{ request()->routeIs('admin.forum.categories*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-folder2"></i>
                            <span>الأقسام الرئيسية</span>
                        </a>
                    </li>
                    @endcan
                    @can('forum-sub-category-table')
                    <li>
                        <a href="{{ route('admin.forum.sub-categories') }}"
                            class="nav-link {{ request()->routeIs('admin.forum.sub-categories*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-folder2-open"></i>
                            <span>الأقسام الفرعية</span>
                        </a>
                    </li>
                    @endcan
                    @can('forum-post-table')
                    <li>
                        <a href="{{ route('admin.forum.posts') }}"
                            class="nav-link {{ request()->routeIs('admin.forum.posts*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-chat-square-text"></i>
                            <span>المنشورات</span>
                        </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcanany
        </ul>

        {{-- Sihati --}}
        <div class="nav-label">صحتي</div>
        <ul>
            {{-- Rooms --}}
            @can('room-table')
            <li class="nav-item">
                <a href="{{ route('admin.sihati.rooms.index') }}"
                    class="nav-link {{ request()->routeIs('admin.sihati.rooms.*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-house-heart"></i>
                    <span>الغرف</span>
                </a>
            </li>
            @endcan

            {{-- Report Templates --}}
            @can('template-table')
            <li class="nav-item">
                <a href="{{ route('admin.sihati.templates.index') }}"
                    class="nav-link {{ request()->routeIs('admin.sihati.templates.*') || request()->routeIs('admin.sihati.fields.*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-journal-medical"></i>
                    <span>قوالب التقارير</span>
                </a>
            </li>
            @endcan

            {{-- Document Templates --}}
            @can('document-template-table')
            <li class="nav-item has-submenu {{ request()->routeIs('admin.sihati.documents.*') ? 'open' : '' }}">
                <a href="#" class="nav-link submenu-toggle">
                    <i class="nav-icon bi bi-file-earmark-text"></i>
                    <span>الوثائق</span>
                    <i class="bi bi-chevron-down ms-auto submenu-arrow"></i>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="{{ route('admin.sihati.documents.authorization') }}"
                            class="nav-link {{ request()->routeIs('admin.sihati.documents.authorization') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-file-earmark-check"></i>
                            <span>وثيقة التفويض</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.sihati.documents.pledge') }}"
                            class="nav-link {{ request()->routeIs('admin.sihati.documents.pledge') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-file-earmark-lock2"></i>
                            <span>وثيقة التعهد</span>
                        </a>
                    </li>
                </ul>
            </li>
            @endcan

            {{-- Outside Medications --}}
            @can('medication-table')
            <li class="nav-item">
                <a href="{{ route('admin.sihati.medications.index') }}"
                    class="nav-link {{ request()->routeIs('admin.sihati.medications.*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-capsule"></i>
                    <span>أدوية المرضى</span>
                </a>
            </li>
            @endcan

            {{-- Diagnoses --}}
            @can('diagnosis-table')
            <li class="nav-item">
                <a href="{{ route('admin.sihati.diagnoses.index') }}"
                    class="nav-link {{ request()->routeIs('admin.sihati.diagnoses.*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-clipboard2-pulse"></i>
                    <span>التشخيصات</span>
                </a>
            </li>
            @endcan

            {{-- Chronic Diseases --}}
            @can('chronic-disease-table')
            <li class="nav-item">
                <a href="{{ route('admin.sihati.chronic-diseases.index') }}"
                    class="nav-link {{ request()->routeIs('admin.sihati.chronic-diseases.*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-heart-pulse"></i>
                    <span>الأمراض المزمنة</span>
                </a>
            </li>
            @endcan

            {{-- Complaints --}}
            @can('complaint-table')
            <li class="nav-item">
                <a href="{{ route('admin.sihati.complaints.index') }}"
                    class="nav-link {{ request()->routeIs('admin.sihati.complaints.*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-chat-left-text"></i>
                    <span>الشكاوى</span>
                </a>
            </li>
            @endcan

            {{-- Medical Visit Forms --}}
            @canany(['visit-form-field-table', 'visit-form-table'])
            <li class="nav-item has-submenu {{ request()->routeIs('admin.sihati.visit-form*') ? 'open' : '' }}">
                <a href="#" class="nav-link submenu-toggle">
                    <i class="nav-icon bi bi-file-earmark-medical"></i>
                    <span>نموذج الزيارة الطبية</span>
                    <i class="bi bi-chevron-down ms-auto submenu-arrow"></i>
                </a>
                <ul class="submenu">
                    @can('visit-form-field-table')
                    <li>
                        <a href="{{ route('admin.sihati.visit-form-fields.index') }}"
                            class="nav-link {{ request()->routeIs('admin.sihati.visit-form-fields.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-list-check"></i>
                            <span>الحقول</span>
                        </a>
                    </li>
                    @endcan
                    @can('visit-form-table')
                    <li>
                        <a href="{{ route('admin.sihati.visit-forms.index') }}"
                            class="nav-link {{ request()->routeIs('admin.sihati.visit-forms.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-journal-check"></i>
                            <span>النماذج المُرسلة</span>
                        </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcanany
        </ul>

        {{-- Accounting --}}
        @can('receipt-table')
        <div class="nav-label">المحاسبة</div>
        <ul>
            <li class="nav-item">
                <a href="{{ route('admin.receipts.index') }}"
                    class="nav-link {{ request()->routeIs('admin.receipts.*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-receipt"></i>
                    <span>سندات القبض</span>
                </a>
            </li>
        </ul>
        @endcan

        {{-- System --}}
        <div class="nav-label">النظام</div>
        <ul>
            @can('notification-table')
            <li class="nav-item">
                <a href="{{ route('admin.notifications.index') }}"
                    class="nav-link {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-bell"></i>
                    <span>الإشعارات</span>
                </a>
            </li>
            @endcan
            @can('role-table')
            <li class="nav-item">
                <a href="{{ route('admin.role.index') }}"
                    class="nav-link {{ request()->routeIs('admin.role.*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-shield-check"></i>
                    <span>الأدوار والصلاحيات</span>
                </a>
            </li>
            @endcan
            @can('employee-table')
            <li class="nav-item">
                <a href="{{ route('admin.employee.index') }}"
                    class="nav-link {{ request()->routeIs('admin.employee.*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-person-gear"></i>
                    <span>المشرفون</span>
                </a>
            </li>
            @endcan
            @can('api-client-table')
            <li class="nav-item">
                <a href="{{ route('admin.api-clients.index') }}"
                    class="nav-link {{ request()->routeIs('admin.api-clients.*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-key"></i>
                    <span>مفاتيح API</span>
                </a>
            </li>
            @endcan
        </ul>

    </nav>

    {{-- Sidebar Footer --}}
    <div class="sidebar-footer">
        <ul>
            <li class="nav-item">
                <a href="{{ route('admin.login.edit', auth('admin')->id()) }}" class="nav-link">
                    <i class="nav-icon bi bi-gear"></i>
                    <span>الإعدادات</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link"
                    onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
                    <i class="nav-icon bi bi-box-arrow-right"></i>
                    <span>تسجيل الخروج</span>
                </a>
            </li>
        </ul>
        <form id="admin-logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
            @csrf
        </form>
        <button class="sidebar-collapse-btn" id="sidebarCollapseBtn" title="طي القائمة">
            <i class="bi bi-arrow-bar-left"></i>
        </button>
    </div>

</aside>
