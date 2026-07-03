<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main class="w-full overflow-x-hidden bg-white selection:bg-primary/10">
    <!-- Hero Section -->
    <section class="relative pt-20 md:pt-32 pb-16 md:pb-24 px-4 bg-slate-50 border-b border-slate-100">
        <div class="absolute inset-0 bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [background-size:40px_40px] opacity-[0.3]"></div>
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-primary/5 rounded-full blur-[120px] -mr-48 -mt-48 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-secondary/5 rounded-full blur-[100px] -ml-24 -mb-24 pointer-events-none"></div>
        
        <div class="container mx-auto relative z-10 text-center">
            <h1 class="text-4xl md:text-7xl font-extrabold text-slate-900 leading-[1.1] mb-8 tracking-tight max-w-4xl mx-auto">
                Service Level Agreement
            </h1>
            <p class="text-lg md:text-2xl text-primary mb-0 leading-relaxed max-w-4xl mx-auto font-extrabold">
                Our commitments to service uptime, database support levels, and technical response times.
            </p>
        </div>
    </section>

    <!-- Content Section -->
    <section class="py-16 md:py-24 px-4 bg-white relative">
        <div class="container mx-auto max-w-4xl text-slate-800 text-lg md:text-xl font-semibold leading-relaxed space-y-8">
            <div class="space-y-4">
                <p>This Service Level Agreement (SLA) outlines the technical performance, support resolution timelines, and service uptime commitments offered by Digisoft Services to clients utilizing our Tally on Cloud hosting and IT maintenance services.</p>
            </div>

            <hr class="border-slate-100" />

            <div class="space-y-4">
                <h2 class="text-2xl font-black text-slate-900">1. Cloud Server Uptime Commitment</h2>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Digisoft Services guarantees a <strong>99.9% Uptime SLA</strong> for our managed Tally on Cloud server environments on a monthly calculation basis.</li>
                    <li>This SLA excludes scheduled maintenance windows (conducted during off-peak hours, usually 12:00 AM to 4:00 AM IST on weekends, notified at least 24 hours in advance) and force majeure events.</li>
                </ul>
            </div>

            <div class="space-y-4">
                <h2 class="text-2xl font-black text-slate-900">2. Technical Support Response & Resolution</h2>
                <p>Support issues are classified according to severity levels, with response times managed accordingly:</p>
                
                <!-- Table for SLA Severity -->
                <div class="overflow-x-auto my-6 border border-slate-100 rounded-2xl">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-slate-950 font-black text-base border-b border-slate-100">
                                <th class="p-4">Severity Level</th>
                                <th class="p-4">Description</th>
                                <th class="p-4">Target Response</th>
                                <th class="p-4">Resolution Target</th>
                            </tr>
                        </thead>
                        <tbody class="text-slate-700 text-base font-semibold">
                            <tr class="border-b border-slate-100">
                                <td class="p-4 text-red-600 font-extrabold">Critical (P1)</td>
                                <td class="p-4">Server completely down or data inaccessible.</td>
                                <td class="p-4">&lt; 30 Minutes</td>
                                <td class="p-4">&lt; 4 Hours</td>
                            </tr>
                            <tr class="border-b border-slate-100">
                                <td class="p-4 text-amber-600 font-extrabold">High (P2)</td>
                                <td class="p-4">Slow server performance, printing or export errors.</td>
                                <td class="p-4">&lt; 2 Hours</td>
                                <td class="p-4">&lt; 12 Hours</td>
                            </tr>
                            <tr>
                                <td class="p-4 text-blue-600 font-extrabold">Standard (P3)</td>
                                <td class="p-4">General licensing questions, new user setups.</td>
                                <td class="p-4">&lt; 4 Hours</td>
                                <td class="p-4">&lt; 24 Hours</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="space-y-4">
                <h2 class="text-2xl font-black text-slate-900">3. Backup Schedules & Recovery Objectives</h2>
                <ul class="list-disc pl-6 space-y-2">
                    <li><strong>Daily Automated Backups:</strong> Database snapshots are captured once every 24 hours and retained securely on redundant backup servers.</li>
                    <li><strong>RPO (Recovery Point Objective):</strong> Maximum data exposure of 24 hours under catastrophic hardware failures.</li>
                    <li><strong>RTO (Recovery Time Objective):</strong> Virtual machine image restoration completed within 4 hours of disaster declaration.</li>
                </ul>
            </div>

            <div class="space-y-4">
                <h2 class="text-2xl font-black text-slate-900">4. Support Contact Channels</h2>
                <p>Support requests must be raised via our verified phone line at <a href="tel:+919650531116" class="text-primary font-bold hover:underline">+91 96505 31116</a> or by email to our helpdesk at <a href="mailto:connect@digisofts.com" class="text-primary font-bold hover:underline">connect@digisofts.com</a> to ensure proper tracking and ticketing validation.</p>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
