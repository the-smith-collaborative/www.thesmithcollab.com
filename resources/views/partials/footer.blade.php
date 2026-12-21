<footer class="site-footer">
    <div class="wrap">
        <div class="footer-grid">
            <section class="footer-col" aria-labelledby="ft-companies">
                <h2 id="ft-companies" class="footer-heading">Our companies</h2>
                <ul>
                    <li><a href="https://rastanicreatives.com" target="_blank" rel="noopener">Ras'tani Creatives</a></li>
                    <li><a href="https://montegoanalytics.com" target="_blank" rel="noopener">Montego Analytics</a></li>
                    <li><a href="https://joycerealtyllc.com" target="_blank" rel="noopener">Joyce Realty</a></li>
                    <li><a href="https://smithempowers.com" target="_blank" rel="noopener">SMITH Foundation</a></li>
                </ul>
            </section>
            <section class="footer-col" aria-labelledby="ft-work">
                <h2 id="ft-work" class="footer-heading">Work with us</h2>
                <ul>
                    <li><a href="{{ route('pricing') }}">Pricing approach</a></li>
                    <li><a href="{{ route('work') }}">Our work</a></li>
                    <li><a href="#contact">Start the conversation</a></li>
                </ul>
            </section>
            <section class="footer-col" aria-labelledby="ft-company">
                <h2 id="ft-company" class="footer-heading">Company</h2>
                <ul>
                    <li><a href="{{ route('about') }}">About us</a></li>
                    <li><a href="{{ route('internship') }}">Internship program</a></li>
                    <li><a href="{{ route('leadership') }}">Leadership</a></li>
                </ul>
            </section>
            <section class="footer-col" aria-labelledby="ft-visit">
                <h2 id="ft-visit" class="footer-heading">Visit or call</h2>
                <address>
                    2211 Dicken Rd, Suite 300H<br>
                    Richmond, VA 23230<br>
                    804-413-9193<br>
                    <a href="mailto:{{ config('site.emails.hello') }}">hello@thesmithcollab.com</a><br>
                    Mon&ndash;Fri, 9 AM&ndash;5 PM
                </address>
            </section>
            <nav class="footer-social" aria-label="Social media">
                <a href="https://www.linkedin.com/company/thesmithcollab" target="_blank" rel="noopener" aria-label="LinkedIn (@@thesmithcollab)">LinkedIn</a>
                <a href="https://www.facebook.com/thesmithcollab" target="_blank" rel="noopener" aria-label="Facebook (@@thesmithcollab)">Facebook</a>
                <a href="https://www.threads.net/@@thesmithcollab" target="_blank" rel="noopener" aria-label="Threads (@@thesmithcollab)">Threads</a>
                <a href="https://www.instagram.com/thesmithcollab" target="_blank" rel="noopener" aria-label="Instagram (@@thesmithcollab)">Instagram</a>
            </nav>
        </div>
        <div class="footer-legal">
            <p class="copyright">&copy; {{ date('Y') }} {{ config('site.legal_name') }}. All rights reserved.</p>
            <nav class="footer-links" aria-label="Legal">
                <a href="{{ route('privacy') }}">Privacy</a>
                <a href="{{ route('terms') }}">Terms</a>
                <a href="{{ route('accessibility') }}">Accessibility</a>
                <a href="{{ route('legal') }}">Legal</a>
                <a href="{{ route('sitemap') }}">Sitemap</a>
            </nav>
            <div class="footer-end">
                <p class="locale">English (United States)</p>
                <a class="staff-crab" href="{{ route('admin.login') }}" aria-label="Staff sign-in" rel="nofollow"><img src="{{ asset('img/crab.webp') }}" alt="" width="16" height="16" loading="lazy"></a>
            </div>
        </div>
    </div>
</footer>
