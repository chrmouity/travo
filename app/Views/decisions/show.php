<?php
$label = $decisionLabels[$decision['status']] ?? $decision['status'];
?>
<section class="space-y-6">
    <div class="rounded-3xl bg-white p-8 shadow-lg ring-1 ring-slate-200">
        <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">Détail décision</p>
                <h1 class="mt-2 text-3xl font-bold text-slate-900"><?php echo htmlspecialchars($decision['title']); ?></h1>
                <p class="mt-3 text-slate-600">Projet : <?php echo htmlspecialchars($decision['project_title']); ?></p>
                <p class="mt-1 text-sm text-slate-500">Auteur : <?php echo htmlspecialchars($decision['author_name']); ?> • Créée le <?php echo htmlspecialchars($decision['created_at']); ?></p>
            </div>
            <span class="inline-flex w-fit rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700"><?php echo htmlspecialchars($label); ?></span>
        </div>

        <div class="mt-6 rounded-2xl bg-slate-50 p-6 ring-1 ring-slate-200">
            <p class="leading-8 text-slate-700"><?php echo nl2br(htmlspecialchars($decision['description'])); ?></p>
        </div>

        <div class="mt-6 grid gap-4 md:grid-cols-2">
            <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200">
                <p class="text-sm font-semibold text-slate-500">Date de réponse</p>
                <p class="mt-2 text-slate-800"><?php echo $decision['validated_at'] ? htmlspecialchars($decision['validated_at']) : 'Aucune réponse enregistrée'; ?></p>
            </div>
            <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200">
                <p class="text-sm font-semibold text-slate-500">Commentaire de réponse</p>
                <p class="mt-2 text-slate-800"><?php echo $decision['response_comment'] ? nl2br(htmlspecialchars($decision['response_comment'])) : 'Aucun commentaire'; ?></p>
            </div>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
        <section class="rounded-3xl bg-white p-6 shadow-lg ring-1 ring-slate-200">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-2xl font-bold text-slate-900">Actions disponibles</h2>
                <?php if ($canEditContent): ?>
                    <a href="<?php echo BASE_URL; ?>/decisions/<?php echo (int) $decision['id']; ?>/edit" class="rounded-xl bg-amber-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-amber-600">Modifier le brouillon</a>
                <?php endif; ?>
            </div>

            <?php if (empty($availableActions)): ?>
                <p class="mt-4 text-slate-600">Aucune action métier disponible pour cette décision.</p>
            <?php else: ?>
                <form action="<?php echo BASE_URL; ?>/decisions/<?php echo (int) $decision['id']; ?>/transition" method="POST" class="mt-5 space-y-4">
                    <div>
                        <label for="response_comment" class="mb-2 block text-sm font-semibold text-slate-700">Commentaire explicatif (optionnel)</label>
                        <textarea id="response_comment" name="response_comment" rows="4" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-200" placeholder="Exemple : budget validé après arbitrage client"></textarea>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <?php foreach ($availableActions as $action): ?>
                            <?php
                                $styles = match ($action) {
                                    'approved' => 'bg-emerald-600 hover:bg-emerald-700',
                                    'rejected' => 'bg-rose-600 hover:bg-rose-700',
                                    'cancelled' => 'bg-slate-600 hover:bg-slate-700',
                                    'pending' => 'bg-blue-600 hover:bg-blue-700',
                                    'draft' => 'bg-amber-500 hover:bg-amber-600',
                                    default => 'bg-slate-800 hover:bg-slate-700',
                                };
                            ?>
                            <button type="submit" name="to_status" value="<?php echo htmlspecialchars($action); ?>" class="rounded-xl px-5 py-3 text-sm font-semibold text-white transition <?php echo $styles; ?>">
                                <?php echo htmlspecialchars($decisionLabels[$action] ?? $action); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </form>
            <?php endif; ?>
        </section>

        <section class="rounded-3xl bg-white p-6 shadow-lg ring-1 ring-slate-200">
            <h2 class="text-2xl font-bold text-slate-900">Historique</h2>

            <?php if (empty($logs)): ?>
                <p class="mt-4 text-slate-600">Aucun log enregistré.</p>
            <?php else: ?>
                <div class="mt-5 space-y-4">
                    <?php foreach ($logs as $log): ?>
                        <article class="rounded-2xl bg-slate-50 p-4 ring-1 ring-slate-200">
                            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                                <p class="text-sm font-semibold text-slate-800"><?php echo htmlspecialchars($log['user_name']); ?></p>
                                <p class="text-xs text-slate-500"><?php echo htmlspecialchars($log['created_at']); ?></p>
                            </div>
                            <p class="mt-2 text-sm text-slate-600">De <strong><?php echo htmlspecialchars($decisionLabels[$log['from_status']] ?? $log['from_status']); ?></strong> vers <strong><?php echo htmlspecialchars($decisionLabels[$log['to_status']] ?? $log['to_status']); ?></strong></p>
                            <p class="mt-3 leading-7 text-slate-700"><?php echo nl2br(htmlspecialchars($log['message'])); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <div class="flex flex-wrap gap-4">
        <a href="<?php echo BASE_URL; ?>/projects/<?php echo (int) $decision['project_id']; ?>" class="inline-flex rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">Retour au chantier</a>
        <a href="<?php echo BASE_URL; ?>/projects/<?php echo (int) $decision['project_id']; ?>/decisions" class="inline-flex rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">Voir toutes les décisions</a>
    </div>
</section>
