<!-- Slide-over Account Drawer Backdrop & Sidebar -->
<div id="accountDrawerBackdrop" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm transition-opacity duration-300 opacity-0 pointer-events-none">
    <div id="accountDrawerPanel" class="fixed inset-y-0 left-0 w-full max-w-sm bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 shadow-2xl p-5 flex flex-col justify-between transform -translate-x-full transition-transform duration-300 ease-out overflow-y-auto">
        
        <div>
            <!-- Drawer Header -->
            <div class="flex items-center justify-between pb-4 border-b border-slate-200 dark:border-slate-800">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-lg bg-gradient-to-tr from-indigo-600 to-purple-600 flex items-center justify-center text-white shadow-md">
                        <i data-lucide="user-cog" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold leading-none">Pengaturan <span class="text-indigo-600 dark:text-indigo-400">Akun</span></h2>
                        <p class="text-[11px] text-slate-500">Math2 Account Drawer</p>
                    </div>
                </div>
                <button id="closeAccountDrawerBtn" class="p-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <!-- Alert Feedback Banner -->
            <div id="authAlert" class="hidden mt-3 p-3 rounded-xl text-xs font-semibold flex items-center gap-2"></div>

            <?php if(auth()->guard()->check()): ?>
                <!-- Member Profile & Config View -->
                <div class="mt-4 flex flex-col gap-4">
                    <!-- Profile Card -->
                    <div class="p-3.5 bg-indigo-50 dark:bg-indigo-950/40 border border-indigo-200 dark:border-indigo-800/60 rounded-xl flex items-center gap-3">
                        <img src="<?php echo e(Auth::user()->avatar_url); ?>" alt="Profile Avatar" class="w-12 h-12 rounded-full object-cover border-2 border-indigo-500 shadow-md shrink-0">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-extrabold text-sm truncate text-slate-900 dark:text-slate-100">@ <?php echo e(Auth::user()->username); ?></h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 truncate"><?php echo e(Auth::user()->email); ?></p>
                            <span class="inline-block mt-0.5 px-2 py-0.2 bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 text-[10px] font-bold rounded-full">
                                Member Terdaftar
                            </span>
                        </div>
                    </div>

                    <!-- Quick Navigation to Rapor SPA Drawer -->
                    <button id="drawerStatsBtn" type="button" class="w-full py-2.5 px-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl shadow flex items-center justify-center gap-2 transition cursor-pointer">
                        <i data-lucide="bar-chart-2" class="w-4 h-4"></i> Buka Rapor Statistik Belajar
                    </button>

                    <!-- Config Akun Form -->
                    <div class="p-3.5 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-800 rounded-xl flex flex-col gap-3">
                        <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider flex items-center gap-1.5">
                            <i data-lucide="sliders" class="w-3.5 h-3.5"></i> Config Profile Akun
                        </h4>

                        <form id="profileForm" class="flex flex-col gap-2.5" enctype="multipart/form-data">
                            <div>
                                <label for="profileAvatar" class="text-[11px] font-bold text-slate-500">Foto Profil / Avatar</label>
                                <input type="file" id="profileAvatar" accept="image/*" class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-600 dark:file:bg-indigo-950 dark:file:text-indigo-400 hover:file:bg-indigo-100 cursor-pointer">
                            </div>
                            <div>
                                <label for="profileUsername" class="text-[11px] font-bold text-slate-500">Username (Unik)</label>
                                <input type="text" id="profileUsername" value="<?php echo e(Auth::user()->username); ?>" class="w-full p-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-xs font-semibold outline-none focus:ring-2 focus:ring-indigo-500" required pattern="[a-zA-Z0-9_-]+" title="Hanya huruf, angka, strip, dan underscore">
                            </div>
                            <div>
                                <label for="profileEmail" class="text-[11px] font-bold text-slate-500">Alamat Email</label>
                                <input type="email" id="profileEmail" value="<?php echo e(Auth::user()->email); ?>" class="w-full p-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-xs font-semibold outline-none focus:ring-2 focus:ring-indigo-500" required>
                            </div>
                            <div>
                                <label for="profilePassword" class="text-[11px] font-bold text-slate-500">Kata Sandi Baru (Opsional)</label>
                                <input type="password" id="profilePassword" placeholder="Biarkan kosong jika tidak diubah" class="w-full p-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-xs outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label for="profilePasswordConfirmation" class="text-[11px] font-bold text-slate-500">Konfirmasi Kata Sandi Baru</label>
                                <input type="password" id="profilePasswordConfirmation" placeholder="Ulangi kata sandi baru" class="w-full p-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-xs outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>
                            <button type="submit" class="w-full py-2 px-3 bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs rounded-lg flex items-center justify-center gap-1.5 transition mt-1 cursor-pointer">
                                <i data-lucide="save" class="w-3.5 h-3.5"></i> Simpan Perubahan Profil
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Bottom Logout Button -->
                <div class="pt-4 border-t border-slate-200 dark:border-slate-800">
                    <button id="logoutBtn" type="button" class="w-full py-2.5 px-3 bg-red-50 dark:bg-red-950/40 hover:bg-red-600 text-red-600 dark:text-red-400 hover:text-white font-bold text-xs rounded-xl flex items-center justify-center gap-2 transition cursor-pointer">
                        <i data-lucide="log-out" class="w-4 h-4"></i> Keluar (Logout)
                    </button>
                </div>
            <?php else: ?>
                <!-- Guest View: Login & Register Tabs -->
                <div class="mt-4 flex flex-col gap-3">
                    
                    <!-- Guest Callout Banner -->
                    <div class="p-3 bg-amber-50 dark:bg-amber-950/40 border border-amber-300 dark:border-amber-700/60 rounded-xl flex items-start gap-2.5">
                        <i data-lucide="sparkles" class="w-5 h-5 text-amber-500 shrink-0 mt-0.5"></i>
                        <div class="text-xs text-slate-700 dark:text-slate-300">
                            <strong class="block text-slate-900 dark:text-slate-100 font-extrabold">Mode Guest Aktif</strong>
                            Buat akun gratis untuk menyimpan rekor latihan permanent & membuka Rapor Statistik!
                        </div>
                    </div>

                    <!-- Tab Selector -->
                    <div class="flex items-center p-1 bg-slate-100 dark:bg-slate-800 rounded-xl">
                        <button id="tabLoginBtn" class="flex-1 py-1.5 text-xs font-extrabold rounded-lg bg-white dark:bg-slate-900 text-indigo-600 dark:text-indigo-400 shadow-sm transition">
                            Masuk (Login)
                        </button>
                        <button id="tabRegisterBtn" class="flex-1 py-1.5 text-xs font-extrabold rounded-lg text-slate-500 hover:text-slate-900 dark:hover:text-white transition">
                            Buat Akun Baru
                        </button>
                    </div>

                    <!-- Login Form -->
                    <form id="loginForm" class="flex flex-col gap-2.5">
                        <div>
                            <label for="loginLogin" class="text-[11px] font-bold text-slate-500">Username atau Email</label>
                            <input type="text" id="loginLogin" placeholder="username atau name@email.com" class="w-full p-2 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg text-xs font-semibold outline-none focus:ring-2 focus:ring-indigo-500" required>
                        </div>
                        <div>
                            <label for="loginPassword" class="text-[11px] font-bold text-slate-500">Kata Sandi</label>
                            <input type="password" id="loginPassword" placeholder="••••••••" class="w-full p-2 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg text-xs outline-none focus:ring-2 focus:ring-indigo-500" required>
                        </div>
                        <div class="flex items-center gap-2">
                            <input type="checkbox" id="loginRemember" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <label for="loginRemember" class="text-xs text-slate-500">Ingat Saya</label>
                        </div>
                        <button type="submit" class="w-full py-2.5 px-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl shadow flex items-center justify-center gap-2 transition mt-1 cursor-pointer">
                            <i data-lucide="log-in" class="w-4 h-4"></i> Masuk Sekarang
                        </button>
                    </form>

                    <!-- Register Form (Hidden by Default) -->
                    <form id="registerForm" class="flex flex-col gap-2.5 hidden">
                        <div>
                            <label for="regUsername" class="text-[11px] font-bold text-slate-500">Username (Unik)</label>
                            <input type="text" id="regUsername" placeholder="Contoh: yuki_ikasari" class="w-full p-2 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg text-xs font-semibold outline-none focus:ring-2 focus:ring-indigo-500" required pattern="[a-zA-Z0-9_-]+" title="Hanya huruf, angka, strip, dan underscore">
                        </div>
                        <div>
                            <label for="regEmail" class="text-[11px] font-bold text-slate-500">Alamat Email</label>
                            <input type="email" id="regEmail" placeholder="name@email.com" class="w-full p-2 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg text-xs font-semibold outline-none focus:ring-2 focus:ring-indigo-500" required>
                        </div>
                        <div>
                            <label for="regPassword" class="text-[11px] font-bold text-slate-500">Kata Sandi (Min 8 Karakter)</label>
                            <input type="password" id="regPassword" placeholder="••••••••" class="w-full p-2 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg text-xs outline-none focus:ring-2 focus:ring-indigo-500" required minlength="8">
                        </div>
                        <div>
                            <label for="regPasswordConfirmation" class="text-[11px] font-bold text-slate-500">Konfirmasi Kata Sandi</label>
                            <input type="password" id="regPasswordConfirmation" placeholder="••••••••" class="w-full p-2 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg text-xs outline-none focus:ring-2 focus:ring-indigo-500" required minlength="8">
                        </div>
                        <button type="submit" class="w-full py-2.5 px-3 bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs rounded-xl shadow flex items-center justify-center gap-2 transition mt-1 cursor-pointer">
                            <i data-lucide="user-plus" class="w-4 h-4"></i> Buat Akun Gratis
                        </button>
                    </form>

                </div>
            <?php endif; ?>
        </div>

        <!-- Footer -->
        <div class="pt-4 text-center border-t border-slate-200 dark:border-slate-800 text-[10px] text-slate-400">
            Math2 Visualizer &copy; 2026
        </div>
    </div>
</div>
<?php /**PATH C:\Users\weixi\scoop\persist\laragon\www\math2\resources\views/components/drawer/account.blade.php ENDPATH**/ ?>