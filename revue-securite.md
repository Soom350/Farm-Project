# Revue locale de sécurité — Timbuktu Farming

## Complément PHP du 2 décembre 2026

- **Moteur local en retard de correctifs.** Le binaire Windows CLI indique PHP 8.2.22, compilé en juillet 2024. Des versions ultérieures ont corrigé des défauts du moteur et des extensions. Vérifier la version et les correctifs du processus HTTP chez l’hébergeur. [Journal officiel PHP](https://www.php.net/ChangeLog-8.php)
- **Erreurs et traces.** En CLI, display_errors et display_startup_errors sont actifs, expose_php est actif et zend.exception_ignore_args est désactivé. Sur le serveur web, désactiver l’affichage et activer le masquage des arguments, conserver la journalisation avec accès restreint. Une divulgation effective de mots de passe dans les traces reste indéterminée.
- **Racine du serveur.** Le dépôt contient un ancien site dans legacy/ et un point d’entrée à la racine. Le routage de repli de .htaccess dépend de mod_rewrite. Servir uniquement public/ et interdire l’exécution de scripts dans public/uploads. La racine réellement publiée reste inconnue.
- **Téléversements.** MediaService::storeUpload valide une extension et conserve le contenu original. Un SVG actif est un risque côté navigateur. Aucune exécution PHP démontrée. La CLI limite les fichiers à 2 Mio alors que le contrôleur accepte 8 Mio ; comparer avec le SAPI web avant de conclure sur la limite réelle.
- **Types de requêtes.** CheckoutController::store convertit en chaîne plusieurs champs avant leur validation. Une valeur de type tableau déclenche un avertissement PHP lors de la conversion et peut provoquer une erreur serveur. Valider le type avant toute conversion. Un effet sur les montants reste indéterminé.
- **Inclusion, commandes et objets.** L’inspection ciblée de app/, routes/, bootstrap/ et du point d’entrée public a trouvé des inclusions à chemins fixes. Aucun passage direct d’un paramètre HTTP à eval, à une commande système ou à unserialize relevé dans ces sources. Laravel possède un chemin de désérialisation de son stockage de session ; l’écriture de ce stockage par un client n’a pas été établie.
- **Dépendances.** Les résultats Composer précédents portent sur les paquets PHP verrouillés. Ils ne couvrent pas le binaire PHP, ses extensions ni le serveur web.

2 décembre 2026. Revue statique ciblée et 50 tests Laravel réussis (181 assertions). Les tests existants ne couvrent pas individuellement les 420 hypothèses. Aucun sondage distant. Les verdicts décrivent la portée exacte des contrôles. Les 13 consignes de méthode du fichier source sont exclues du décompte.


## Points 1 à 20

1. **robots.txt information disclosure** — Contrôle observé. public/robots.txt ne révèle aucun chemin privé.
2. **sitemap.xml information disclosure** — Non observé dans l’inventaire public local. À comparer avec les fichiers publiés sur le serveur.
3. **Directory listing enabled** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
4. **Hidden administrative paths** — Contrôle observé. routes/web.php et EnsureUserIsAdmin.php imposent une garde séparée, une identité Supabase concordante et un rôle admin vérifié sur chaque route protégée.
5. **Hidden API endpoints** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
6. **Backup files exposed** — Non observé dans l’inventaire public local. À comparer avec les fichiers publiés sur le serveur.
7. **Temporary files exposed** — Non observé dans l’inventaire public local. À comparer avec les fichiers publiés sur le serveur.
8. **Source maps exposed** — Non observé dans l’inventaire public local. À comparer avec les fichiers publiés sur le serveur.
9. **Git repository exposed** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
10. **Environment/configuration files exposed** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
11. **Debug endpoints exposed** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
12. **Development/test endpoints exposed** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
13. **Server/version disclosure** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
14. **Framework/version disclosure** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
15. **Technology stack disclosure** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
16. **Verbose error messages** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
17. **Stack traces exposed** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
18. **Internal hostnames/IPs disclosed** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
19. **Secrets/API keys exposed in client code** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
20. **Sensitive comments in HTML/JS** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.

## Points 21 à 40

21. **Username/email enumeration** — À vérifier. LoginRequest.php limite par couple courriel/IP et distingue le compte non confirmé. Les conditions réelles dépendent également du fournisseur et des proxys.
22. **Weak password policy** — Contrôle observé dans les parcours concernés. Voir LoginRequest.php, AppServiceProvider.php, routes/auth.php et les contrôleurs Auth pour les règles de mot de passe, la limitation des tentatives et la rotation des sessions.
23. **Missing rate limiting on login** — Contrôle observé dans les parcours concernés. Voir LoginRequest.php, AppServiceProvider.php, routes/auth.php et les contrôleurs Auth pour les règles de mot de passe, la limitation des tentatives et la rotation des sessions.
24. **Brute-force protection bypass** — À vérifier. LoginRequest.php limite par couple courriel/IP et distingue le compte non confirmé. Les conditions réelles dépendent également du fournisseur et des proxys.
25. **Credential stuffing protection missing** — À vérifier. LoginRequest.php limite par couple courriel/IP et distingue le compte non confirmé. Les conditions réelles dépendent également du fournisseur et des proxys.
26. **Authentication bypass** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
27. **Alternative authentication path bypass** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
28. **Case-sensitivity authentication flaw** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
29. **Password reset user enumeration** — Contrôle partiel. PasswordResetLinkController.php retourne un message commun en cas de retour normal du fournisseur. Délais et erreurs distantes restent à comparer.
30. **Password reset token leakage** — Risque résiduel. supabase-callback.blade.php nettoie l’adresse après lecture. Un token_hash reçu en query peut déjà figurer dans les journaux du frontal.
31. **Password reset token reuse** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
32. **Password reset token not expiring** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
33. **Password reset poisoning** — Risque conditionnel. bootstrap/app.php:16 accepte tous les proxys. app/Support/helpers.php:48 utilise une URL de retour configurée ou la déduit de la requête. Vérifier les hôtes et les redirections autorisés en production.
34. **Password change without current-password verification** — Contrôle observé dans les parcours concernés. Voir LoginRequest.php, AppServiceProvider.php, routes/auth.php et les contrôleurs Auth pour les règles de mot de passe, la limitation des tentatives et la rotation des sessions.
35. **MFA missing on sensitive operation** — Lacune applicative. LoginRequest.php et EnsureUserIsAdmin.php ne demandent aucune preuve de second facteur pour la session admin. Une protection en amont reste à vérifier.
36. **MFA bypass** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
37. **MFA recovery weakness** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
38. **Remember-me token weakness** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
39. **Session remains valid after password change** — Risque conditionnel. Les sessions clients Laravel sont indépendantes de Supabase. Les deux contrôleurs de changement de mot de passe ne révoquent pas les autres sessions Laravel. Vérification à deux sessions nécessaire.
40. **Account takeover through authentication logic** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.

## Points 41 à 60

41. **Session fixation** — Contrôle observé dans les parcours concernés. Voir LoginRequest.php, AppServiceProvider.php, routes/auth.php et les contrôleurs Auth pour les règles de mot de passe, la limitation des tentatives et la rotation des sessions.
42. **Session ID not rotated after login** — Contrôle observé dans les parcours concernés. Voir LoginRequest.php, AppServiceProvider.php, routes/auth.php et les contrôleurs Auth pour les règles de mot de passe, la limitation des tentatives et la rotation des sessions.
43. **Session not invalidated on logout** — Contrôle observé dans les parcours concernés. Voir LoginRequest.php, AppServiceProvider.php, routes/auth.php et les contrôleurs Auth pour les règles de mot de passe, la limitation des tentatives et la rotation des sessions.
44. **Long-lived session** — Configuration à vérifier. config/session.php prévoit une session en base, 120 minutes, HttpOnly et SameSite lax par défaut. Secure dépend de la configuration. Examiner le cookie réellement émis.
45. **Predictable session identifier** — Configuration à vérifier. config/session.php prévoit une session en base, 120 minutes, HttpOnly et SameSite lax par défaut. Secure dépend de la configuration. Examiner le cookie réellement émis.
46. **Missing Secure cookie flag** — Configuration à vérifier. config/session.php prévoit une session en base, 120 minutes, HttpOnly et SameSite lax par défaut. Secure dépend de la configuration. Examiner le cookie réellement émis.
47. **Missing HttpOnly cookie flag** — Configuration à vérifier. config/session.php prévoit une session en base, 120 minutes, HttpOnly et SameSite lax par défaut. Secure dépend de la configuration. Examiner le cookie réellement émis.
48. **Weak SameSite configuration** — Configuration à vérifier. config/session.php prévoit une session en base, 120 minutes, HttpOnly et SameSite lax par défaut. Secure dépend de la configuration. Examiner le cookie réellement émis.
49. **Sensitive data stored in cookies** — Configuration à vérifier. config/session.php prévoit une session en base, 120 minutes, HttpOnly et SameSite lax par défaut. Secure dépend de la configuration. Examiner le cookie réellement émis.
50. **JWT stored insecurely** — Configuration à vérifier. config/session.php prévoit une session en base, 120 minutes, HttpOnly et SameSite lax par défaut. Secure dépend de la configuration. Examiner le cookie réellement émis.
51. **JWT sensitive claims exposed** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
52. **JWT algorithm confusion** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
53. **JWT signature validation weakness** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
54. **JWT expiration validation weakness** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
55. **JWT key/configuration disclosure** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
56. **Horizontal privilege escalation** — Contrôle partiel. Sur les commandes examinées, AccountController et CheckoutController filtrent par propriétaire. Admin/OrderController contrôle la propriété du PDF ou exige la route admin protégée.
57. **Vertical privilege escalation** — Contrôle observé. routes/web.php et EnsureUserIsAdmin.php imposent une garde séparée, une identité Supabase concordante et un rôle admin vérifié sur chaque route protégée.
58. **IDOR/BOLA** — Contrôle partiel. Sur les commandes examinées, AccountController et CheckoutController filtrent par propriétaire. Admin/OrderController contrôle la propriété du PDF ou exige la route admin protégée.
59. **Unauthorized profile access** — Contrôle partiel. Sur les commandes examinées, AccountController et CheckoutController filtrent par propriétaire. Admin/OrderController contrôle la propriété du PDF ou exige la route admin protégée.
60. **Unauthorized order access** — Contrôle partiel. Sur les commandes examinées, AccountController et CheckoutController filtrent par propriétaire. Admin/OrderController contrôle la propriété du PDF ou exige la route admin protégée.

## Points 61 à 80

61. **Unauthorized document access** — Contrôle partiel. Sur les commandes examinées, AccountController et CheckoutController filtrent par propriétaire. Admin/OrderController contrôle la propriété du PDF ou exige la route admin protégée.
62. **Unauthorized invoice access** — Contrôle partiel. Sur les commandes examinées, AccountController et CheckoutController filtrent par propriétaire. Admin/OrderController contrôle la propriété du PDF ou exige la route admin protégée.
63. **Unauthorized API object access** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
64. **User ID manipulation** — Contrôle partiel. Sur les commandes examinées, AccountController et CheckoutController filtrent par propriétaire. Admin/OrderController contrôle la propriété du PDF ou exige la route admin protégée.
65. **Object ID manipulation** — Contrôle partiel. Sur les commandes examinées, AccountController et CheckoutController filtrent par propriétaire. Admin/OrderController contrôle la propriété du PDF ou exige la route admin protégée.
66. **Missing ownership verification** — Contrôle partiel. Sur les commandes examinées, AccountController et CheckoutController filtrent par propriétaire. Admin/OrderController contrôle la propriété du PDF ou exige la route admin protégée.
67. **Admin endpoint accessible to normal user** — Contrôle observé. routes/web.php et EnsureUserIsAdmin.php imposent une garde séparée, une identité Supabase concordante et un rôle admin vérifié sur chaque route protégée.
68. **Hidden admin functionality accessible** — Contrôle observé. routes/web.php et EnsureUserIsAdmin.php imposent une garde séparée, une identité Supabase concordante et un rôle admin vérifié sur chaque route protégée.
69. **HTTP method-based access-control bypass** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
70. **Parameter-based authorization bypass** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
71. **Role parameter tampering** — Contrôle observé. routes/web.php et EnsureUserIsAdmin.php imposent une garde séparée, une identité Supabase concordante et un rôle admin vérifié sur chaque route protégée.
72. **Client-side-only authorization** — Contrôle observé. routes/web.php et EnsureUserIsAdmin.php imposent une garde séparée, une identité Supabase concordante et un rôle admin vérifié sur chaque route protégée.
73. **Authorization missing on API endpoint** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
74. **Authorization inconsistency between UI and API** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
75. **Access control bypass through alternate endpoint** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
76. **Access control bypass through path normalization** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
77. **Case-based access-control bypass** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
78. **Duplicate-parameter authorization bypass** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
79. **Mass assignment / over-posting** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
80. **Privilege escalation through object properties** — Contrôle observé. routes/web.php et EnsureUserIsAdmin.php imposent une garde séparée, une identité Supabase concordante et un rôle admin vérifié sur chaque route protégée.

## Points 81 à 100

81. **SQL injection** — Contrôle partiel. Les recherches de commandes utilisent des paramètres Eloquent ; les selectRaw relevés dans AccountController et Admin/DashboardController contiennent des agrégats fixes.
82. **Blind SQL injection** — Contrôle partiel. Les recherches de commandes utilisent des paramètres Eloquent ; les selectRaw relevés dans AccountController et Admin/DashboardController contiennent des agrégats fixes.
83. **Time-based SQL injection** — Contrôle partiel. Les recherches de commandes utilisent des paramètres Eloquent ; les selectRaw relevés dans AccountController et Admin/DashboardController contiennent des agrégats fixes.
84. **UNION-based SQL injection** — Contrôle partiel. Les recherches de commandes utilisent des paramètres Eloquent ; les selectRaw relevés dans AccountController et Admin/DashboardController contiennent des agrégats fixes.
85. **Error-based SQL injection** — Contrôle partiel. Les recherches de commandes utilisent des paramètres Eloquent ; les selectRaw relevés dans AccountController et Admin/DashboardController contiennent des agrégats fixes.
86. **Second-order SQL injection** — Contrôle partiel. Les recherches de commandes utilisent des paramètres Eloquent ; les selectRaw relevés dans AccountController et Admin/DashboardController contiennent des agrégats fixes.
87. **NoSQL injection** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
88. **LDAP injection** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
89. **XPath injection** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
90. **XML injection** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
91. **OS command injection** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
92. **Blind command injection** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
93. **Template injection** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
94. **Server-side template injection** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
95. **Client-side template injection** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
96. **Expression-language injection** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
97. **Header injection** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
98. **CRLF injection** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
99. **Host header injection** — Risque conditionnel. bootstrap/app.php:16 accepte tous les proxys. app/Support/helpers.php:48 utilise une URL de retour configurée ou la déduit de la requête. Vérifier les hôtes et les redirections autorisés en production.
100. **SMTP/header injection** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.

## Points 101 à 120

101. **Log injection** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
102. **CSV injection** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
103. **HTML injection** — Contrôle partiel. public/script.js:775 construit le panier avec innerHTML et échappe les champs produit. La revue de ce composant ne couvre pas tous les contextes de rendu.
104. **JavaScript injection** — Contrôle partiel. public/script.js:775 construit le panier avec innerHTML et échappe les champs produit. La revue de ce composant ne couvre pas tous les contextes de rendu.
105. **JSON injection** — Contrôle partiel. public/script.js:775 construit le panier avec innerHTML et échappe les champs produit. La revue de ce composant ne couvre pas tous les contextes de rendu.
106. **CSS injection** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
107. **GraphQL injection/manipulation** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
108. **ORM/query manipulation** — Contrôle partiel. Les recherches de commandes utilisent des paramètres Eloquent ; les selectRaw relevés dans AccountController et Admin/DashboardController contiennent des agrégats fixes.
109. **Search/filter injection** — Contrôle partiel. Les recherches de commandes utilisent des paramètres Eloquent ; les selectRaw relevés dans AccountController et Admin/DashboardController contiennent des agrégats fixes.
110. **Second-order injection through stored data** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
111. **Reflected XSS** — Contrôle partiel. public/script.js:775 construit le panier avec innerHTML et échappe les champs produit. La revue de ce composant ne couvre pas tous les contextes de rendu.
112. **Stored XSS** — Contrôle partiel. public/script.js:775 construit le panier avec innerHTML et échappe les champs produit. La revue de ce composant ne couvre pas tous les contextes de rendu.
113. **DOM-based XSS** — Contrôle partiel. public/script.js:775 construit le panier avec innerHTML et échappe les champs produit. La revue de ce composant ne couvre pas tous les contextes de rendu.
114. **XSS in HTML context** — Contrôle partiel. public/script.js:775 construit le panier avec innerHTML et échappe les champs produit. La revue de ce composant ne couvre pas tous les contextes de rendu.
115. **XSS in attribute context** — Contrôle partiel. public/script.js:775 construit le panier avec innerHTML et échappe les champs produit. La revue de ce composant ne couvre pas tous les contextes de rendu.
116. **XSS in JavaScript context** — Contrôle partiel. public/script.js:775 construit le panier avec innerHTML et échappe les champs produit. La revue de ce composant ne couvre pas tous les contextes de rendu.
117. **XSS in URL context** — Contrôle partiel. public/script.js:775 construit le panier avec innerHTML et échappe les champs produit. La revue de ce composant ne couvre pas tous les contextes de rendu.
118. **XSS through SVG** — Risque conditionnel. MediaService::storeUpload accepte les SVG et déplace le contenu original dans public/uploads. Fonction réservée aux administrateurs. Assainissement du SVG et retrait des métadonnées absents à cet endroit. Aucune exécution serveur démontrée.
119. **XSS through file upload** — Risque conditionnel. MediaService::storeUpload accepte les SVG et déplace le contenu original dans public/uploads. Fonction réservée aux administrateurs. Assainissement du SVG et retrait des métadonnées absents à cet endroit. Aucune exécution serveur démontrée.
120. **XSS through error pages** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.

## Points 121 à 140

121. **XSS through search functionality** — Contrôle partiel. public/script.js:775 construit le panier avec innerHTML et échappe les champs produit. La revue de ce composant ne couvre pas tous les contextes de rendu.
122. **XSS through profile fields** — Contrôle partiel. public/script.js:775 construit le panier avec innerHTML et échappe les champs produit. La revue de ce composant ne couvre pas tous les contextes de rendu.
123. **XSS through HTTP headers** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
124. **XSS filter/WAF bypass** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
125. **Dangling markup injection** — Contrôle partiel. public/script.js:775 construit le panier avec innerHTML et échappe les champs produit. La revue de ce composant ne couvre pas tous les contextes de rendu.
126. **DOM clobbering** — Contrôle partiel. public/script.js:775 construit le panier avec innerHTML et échappe les champs produit. La revue de ce composant ne couvre pas tous les contextes de rendu.
127. **Unsafe postMessage handling** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
128. **DOM-based open redirect** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
129. **DOM cookie manipulation** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
130. **DOM JavaScript injection** — Contrôle partiel. public/script.js:775 construit le panier avec innerHTML et échappe les champs produit. La revue de ce composant ne couvre pas tous les contextes de rendu.
131. **DOM link manipulation** — Contrôle partiel. public/script.js:775 construit le panier avec innerHTML et échappe les champs produit. La revue de ce composant ne couvre pas tous les contextes de rendu.
132. **DOM WebSocket URL manipulation** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
133. **Unsafe setRequestHeader usage** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
134. **HTML5 storage manipulation** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
135. **Client-side prototype pollution** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
136. **CSRF on state-changing action** — Contrôle partiel. Groupe web Laravel et exception CSRF explicite pour Stripe dans bootstrap/app.php. Le contrôleur du webhook vérifie la signature. Validation en navigateur non réalisée.
137. **Missing CSRF token** — Contrôle partiel. Groupe web Laravel et exception CSRF explicite pour Stripe dans bootstrap/app.php. Le contrôleur du webhook vérifie la signature. Validation en navigateur non réalisée.
138. **Predictable CSRF token** — Contrôle partiel. Groupe web Laravel et exception CSRF explicite pour Stripe dans bootstrap/app.php. Le contrôleur du webhook vérifie la signature. Validation en navigateur non réalisée.
139. **CSRF token validation bypass** — Contrôle partiel. Groupe web Laravel et exception CSRF explicite pour Stripe dans bootstrap/app.php. Le contrôleur du webhook vérifie la signature. Validation en navigateur non réalisée.
140. **SameSite bypass** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.

## Points 141 à 160

141. **Referer-based CSRF bypass** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
142. **CORS wildcard with sensitive data** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
143. **Arbitrary Origin reflected** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
144. **Credentials allowed with unsafe origin** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
145. **CORS trust of null origin** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
146. **CORS trust of subdomains** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
147. **Missing security headers** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
148. **Weak Content-Security-Policy** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
149. **Clickjacking** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
150. **Unsafe framing configuration** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
151. **Path traversal** — Contrôle partiel. MediaService::isAllowedPath rejette les doubles points et storeUpload construit le nom de destination. Les documents utilisent le disque local. Les droits du serveur restent à vérifier.
152. **Encoded path traversal** — Contrôle partiel. MediaService::isAllowedPath rejette les doubles points et storeUpload construit le nom de destination. Les documents utilisent le disque local. Les droits du serveur restent à vérifier.
153. **Double-encoding traversal** — Contrôle partiel. MediaService::isAllowedPath rejette les doubles points et storeUpload construit le nom de destination. Les documents utilisent le disque local. Les droits du serveur restent à vérifier.
154. **Null-byte/path parsing issue** — Contrôle partiel. MediaService::isAllowedPath rejette les doubles points et storeUpload construit le nom de destination. Les documents utilisent le disque local. Les droits du serveur restent à vérifier.
155. **Local file inclusion** — Contrôle partiel. MediaService::isAllowedPath rejette les doubles points et storeUpload construit le nom de destination. Les documents utilisent le disque local. Les droits du serveur restent à vérifier.
156. **Remote file inclusion** — Contrôle partiel. MediaService::isAllowedPath rejette les doubles points et storeUpload construit le nom de destination. Les documents utilisent le disque local. Les droits du serveur restent à vérifier.
157. **Arbitrary file read** — Contrôle partiel. MediaService::isAllowedPath rejette les doubles points et storeUpload construit le nom de destination. Les documents utilisent le disque local. Les droits du serveur restent à vérifier.
158. **Arbitrary file write** — Contrôle partiel. MediaService::isAllowedPath rejette les doubles points et storeUpload construit le nom de destination. Les documents utilisent le disque local. Les droits du serveur restent à vérifier.
159. **Arbitrary file deletion** — Contrôle partiel. MediaService::isAllowedPath rejette les doubles points et storeUpload construit le nom de destination. Les documents utilisent le disque local. Les droits du serveur restent à vérifier.
160. **Unrestricted file upload** — Risque conditionnel. MediaService::storeUpload accepte les SVG et déplace le contenu original dans public/uploads. Fonction réservée aux administrateurs. Assainissement du SVG et retrait des métadonnées absents à cet endroit. Aucune exécution serveur démontrée.

## Points 161 à 180

161. **Content-Type validation bypass** — Défaut confirmé dans le code. Admin/MediaController valide la présence et la taille. MediaService choisit le format à partir de l’extension du nom client, sans vérifier que le contenu correspond.
162. **Extension validation bypass** — Risque conditionnel. MediaService::storeUpload accepte les SVG et déplace le contenu original dans public/uploads. Fonction réservée aux administrateurs. Assainissement du SVG et retrait des métadonnées absents à cet endroit. Aucune exécution serveur démontrée.
163. **Filename/path manipulation** — Contrôle partiel. MediaService::isAllowedPath rejette les doubles points et storeUpload construit le nom de destination. Les documents utilisent le disque local. Les droits du serveur restent à vérifier.
164. **Archive extraction traversal** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
165. **Server-side execution through upload** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
166. **SSRF** — À vérifier. SupabaseAuthClient construit la destination depuis la configuration serveur. Aucun accès interne démontré. Routage et filtrage réseau de production inconnus.
167. **Blind SSRF** — À vérifier. SupabaseAuthClient construit la destination depuis la configuration serveur. Aucun accès interne démontré. Routage et filtrage réseau de production inconnus.
168. **SSRF through URL parser confusion** — À vérifier. SupabaseAuthClient construit la destination depuis la configuration serveur. Aucun accès interne démontré. Routage et filtrage réseau de production inconnus.
169. **SSRF through redirects** — À vérifier. SupabaseAuthClient construit la destination depuis la configuration serveur. Aucun accès interne démontré. Routage et filtrage réseau de production inconnus.
170. **SSRF through alternate IP representations** — À vérifier. SupabaseAuthClient construit la destination depuis la configuration serveur. Aucun accès interne démontré. Routage et filtrage réseau de production inconnus.
171. **SSRF through DNS rebinding behavior** — À vérifier. SupabaseAuthClient construit la destination depuis la configuration serveur. Aucun accès interne démontré. Routage et filtrage réseau de production inconnus.
172. **Internal service access** — À vérifier. SupabaseAuthClient construit la destination depuis la configuration serveur. Aucun accès interne démontré. Routage et filtrage réseau de production inconnus.
173. **Cloud metadata exposure** — À vérifier. SupabaseAuthClient construit la destination depuis la configuration serveur. Aucun accès interne démontré. Routage et filtrage réseau de production inconnus.
174. **Internal admin interface access** — À vérifier. SupabaseAuthClient construit la destination depuis la configuration serveur. Aucun accès interne démontré. Routage et filtrage réseau de production inconnus.
175. **SSRF through image/webhook/import functionality** — À vérifier. SupabaseAuthClient construit la destination depuis la configuration serveur. Aucun accès interne démontré. Routage et filtrage réseau de production inconnus.
176. **API endpoint enumeration** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
177. **Undocumented API discovery** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
178. **Excessive data exposure** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
179. **BOLA/IDOR** — Contrôle partiel. Sur les commandes examinées, AccountController et CheckoutController filtrent par propriétaire. Admin/OrderController contrôle la propriété du PDF ou exige la route admin protégée.
180. **Broken function-level authorization** — Contrôle observé. routes/web.php et EnsureUserIsAdmin.php imposent une garde séparée, une identité Supabase concordante et un rôle admin vérifié sur chaque route protégée.

## Points 181 à 200

181. **Mass assignment** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
182. **Excessive object properties accepted** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
183. **Missing input validation** — Défaut de validation observé. CartController::update convertit directement sku et qty en scalaires. Les types inattendus ne sont pas explicitement rejetés. Impact financier non établi.
184. **Weak API authentication** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
185. **API key exposure** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
186. **API key accepted after expiration** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
187. **Missing API rate limiting** — À vérifier. CartController::sync vérifie le type du tableau extérieur sans plafond explicite à cet endroit. Examiner les limites du service et du frontal.
188. **Rate-limit bypass** — À vérifier. LoginRequest.php limite par couple courriel/IP et distingue le compte non confirmé. Les conditions réelles dépendent également du fournisseur et des proxys.
189. **Pagination abuse** — À vérifier. CartController::sync vérifie le type du tableau extérieur sans plafond explicite à cet endroit. Examiner les limites du service et du frontal.
190. **Excessive resource consumption** — À vérifier. CartController::sync vérifie le type du tableau extérieur sans plafond explicite à cet endroit. Examiner les limites du service et du frontal.
191. **GraphQL introspection exposure** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
192. **GraphQL authorization weakness** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
193. **GraphQL batching abuse** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
194. **WebSocket authentication weakness** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
195. **WebSocket authorization weakness** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
196. **Price manipulation** — Contrôle partiel. CheckoutController et CheckoutService recalculent les montants et fixent XOF côté serveur. Les limites extrêmes restent à valider.
197. **Quantity manipulation** — Contrôle partiel. CheckoutController et CheckoutService recalculent les montants et fixent XOF côté serveur. Les limites extrêmes restent à valider.
198. **Negative quantity/value** — Contrôle partiel. CheckoutController et CheckoutService recalculent les montants et fixent XOF côté serveur. Les limites extrêmes restent à valider.
199. **Currency manipulation** — Contrôle partiel. CheckoutController et CheckoutService recalculent les montants et fixent XOF côté serveur. Les limites extrêmes restent à valider.
200. **Discount abuse** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.

## Points 201 à 220

201. **Coupon reuse** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
202. **Coupon stacking abuse** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
203. **Free/negative-cost transaction** — Contrôle partiel. CheckoutController et CheckoutService recalculent les montants et fixent XOF côté serveur. Les limites extrêmes restent à valider.
204. **Workflow step skipping** — À vérifier. OrderFulfillmentService utilise des transactions et des verrous pour plusieurs transitions. Vérifier les transitions métier permises, les reprises et les demandes simultanées.
205. **Workflow step repetition** — À vérifier. OrderFulfillmentService utilise des transactions et des verrous pour plusieurs transitions. Vérifier les transitions métier permises, les reprises et les demandes simultanées.
206. **Client-side trust** — Contrôle partiel. CheckoutController et CheckoutService recalculent les montants et fixent XOF côté serveur. Les limites extrêmes restent à valider.
207. **Race condition** — À vérifier. OrderFulfillmentService utilise des transactions et des verrous pour plusieurs transitions. Vérifier les transitions métier permises, les reprises et les demandes simultanées.
208. **TOCTOU flaw** — À vérifier. OrderFulfillmentService utilise des transactions et des verrous pour plusieurs transitions. Vérifier les transitions métier permises, les reprises et les demandes simultanées.
209. **Duplicate transaction** — À vérifier. OrderFulfillmentService utilise des transactions et des verrous pour plusieurs transitions. Vérifier les transitions métier permises, les reprises et les demandes simultanées.
210. **Replay of sensitive request** — À vérifier. OrderFulfillmentService utilise des transactions et des verrous pour plusieurs transitions. Vérifier les transitions métier permises, les reprises et les demandes simultanées.
211. **Account registration abuse** — Contrôle observé dans les parcours concernés. Voir LoginRequest.php, AppServiceProvider.php, routes/auth.php et les contrôleurs Auth pour les règles de mot de passe, la limitation des tentatives et la rotation des sessions.
212. **Email verification workflow abuse** — Contrôle observé dans les parcours concernés. Voir LoginRequest.php, AppServiceProvider.php, routes/auth.php et les contrôleurs Auth pour les règles de mot de passe, la limitation des tentatives et la rotation des sessions.
213. **Referral/reward abuse** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
214. **Resource ownership logic flaw** — Contrôle partiel. Sur les commandes examinées, AccountController et CheckoutController filtrent par propriétaire. Admin/OrderController contrôle la propriété du PDF ou exige la route admin protégée.
215. **Unusual input causing inconsistent business state** — À vérifier. OrderFulfillmentService utilise des transactions et des verrous pour plusieurs transitions. Vérifier les transitions métier permises, les reprises et les demandes simultanées.
216. **XXE** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
217. **Blind XXE** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
218. **XML entity expansion** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
219. **Unsafe YAML parsing** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
220. **Unsafe JSON parsing** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.

## Points 221 à 240

221. **Insecure deserialization** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
222. **Gadget-chain exposure** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
223. **Unsafe object reconstruction** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
224. **PDF/document parser attack surface** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
225. **Image parser attack surface** — Risque conditionnel. MediaService::storeUpload accepte les SVG et déplace le contenu original dans public/uploads. Fonction réservée aux administrateurs. Assainissement du SVG et retrait des métadonnées absents à cet endroit. Aucune exécution serveur démontrée.
226. **Archive parser weakness** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
227. **Metadata leakage** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
228. **EXIF/private metadata exposure** — Risque conditionnel. MediaService::storeUpload accepte les SVG et déplace le contenu original dans public/uploads. Fonction réservée aux administrateurs. Assainissement du SVG et retrait des métadonnées absents à cet endroit. Aucune exécution serveur démontrée.
229. **Sensitive temporary files** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
230. **Data export information disclosure** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
231. **HTTP request smuggling** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
232. **CL.TE desynchronization** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
233. **TE.CL desynchronization** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
234. **TE.TE ambiguity** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
235. **HTTP/2 request smuggling** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
236. **Client-side desynchronization** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
237. **HTTP Host header attack** — Risque conditionnel. bootstrap/app.php:16 accepte tous les proxys. app/Support/helpers.php:48 utilise une URL de retour configurée ou la déduit de la requête. Vérifier les hôtes et les redirections autorisés en production.
238. **Password-reset poisoning via Host** — Risque conditionnel. bootstrap/app.php:16 accepte tous les proxys. app/Support/helpers.php:48 utilise une URL de retour configurée ou la déduit de la requête. Vérifier les hôtes et les redirections autorisés en production.
239. **Web cache poisoning** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
240. **Web cache deception** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.

## Points 241 à 260

241. **Cache key confusion** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
242. **Sensitive response cached** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
243. **Cache-control weakness** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
244. **Open redirect** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
245. **URL/parser normalization discrepancy** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
246. **Server-side prototype pollution** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
247. **Prototype pollution through JSON** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
248. **Prototype pollution through query parameters** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
249. **Prototype pollution leading to authorization impact** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
250. **Prototype pollution leading to code execution** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
251. **Web message origin confusion** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
252. **WebSocket origin validation weakness** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
253. **WebSocket message injection** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
254. **Service-worker security issue** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
255. **Service-worker scope abuse** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
256. **Web cache interaction flaw** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
257. **Browser parsing discrepancy** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
258. **URL parser discrepancy** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
259. **Client-side path manipulation** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
260. **Unsafe dynamic JavaScript loading** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.

## Points 261 à 280

261. **OAuth redirect URI weakness** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
262. **Open redirect in OAuth flow** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
263. **Authorization-code leakage** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
264. **State parameter weakness** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
265. **PKCE missing where relevant** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
266. **OAuth account-linking flaw** — Contrôle partiel. RegistrationService exige un courriel confirmé et refuse une autre identité pour un compte déjà lié. La concurrence et la politique d’alias du fournisseur restent à vérifier.
267. **OAuth login CSRF** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
268. **Token substitution** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
269. **Token leakage through referrer/history** — Risque résiduel. supabase-callback.blade.php nettoie l’adresse après lecture. Un token_hash reçu en query peut déjà figurer dans les journaux du frontal.
270. **SSO authorization bypass** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
271. **Email/account identity confusion** — Contrôle partiel. RegistrationService exige un courriel confirmé et refuse une autre identité pour un compte déjà lié. La concurrence et la politique d’alias du fournisseur restent à vérifier.
272. **Account pre-hijacking condition** — Contrôle partiel. RegistrationService exige un courriel confirmé et refuse une autre identité pour un compte déjà lié. La concurrence et la politique d’alias du fournisseur restent à vérifier.
273. **Weak identity verification** — Contrôle partiel. RegistrationService exige un courriel confirmé et refuse une autre identité pour un compte déjà lié. La concurrence et la politique d’alias du fournisseur restent à vérifier.
274. **Logout/session inconsistency across SSO** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
275. **Improper token audience validation** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
276. **Passwords stored insecurely** — Contrôle observé dans le flux actif. Les mots de passe sont traités par Supabase. Les migrations retirent la colonne locale. Archives et sauvegardes hors périmètre.
277. **Weak password hashing** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
278. **Unsalted password hashes** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
279. **Hardcoded credentials** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
280. **Hardcoded API keys** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.

## Points 281 à 300

281. **Hardcoded private keys** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
282. **Weak random number generation** — Contrôle partiel. Order::makeRef utilise random_bytes, et les routes client vérifient également le propriétaire. Les autres jetons dépendent de leur émetteur.
283. **Predictable security tokens** — Contrôle partiel. Order::makeRef utilise random_bytes, et les routes client vérifient également le propriétaire. Les autres jetons dépendent de leur émetteur.
284. **Sensitive data over HTTP** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
285. **Weak TLS configuration** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
286. **Certificate validation weakness** — Contrôle observé pour la connexion Supabase. SupabaseAuthClient::caBundle retourne un fichier CA configuré ou true pour activer la vérification standard.
287. **Weak encryption algorithm** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
288. **Static encryption key** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
289. **Key reuse across contexts** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
290. **Sensitive information in logs** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
291. **Sensitive data in error messages** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
292. **Stack traces in production** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
293. **Database errors exposed** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
294. **Internal service errors exposed** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
295. **Debug mode enabled** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
296. **Debug endpoints exposed** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
297. **Authentication events not logged** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
298. **Privileged actions not logged** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
299. **Security events not monitored** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
300. **Log injection / log forging** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.

## Points 301 à 320

301. **Vulnerable dependency** — Avis confirmés par les audits précédents de cette session sur les fichiers de verrouillage. 18 avis Composer touchent 7 paquets de production. npm signale 7 vulnérabilités. Exploitabilité dans la boutique non établie.
302. **Outdated framework** — Avis confirmés par les audits précédents de cette session sur les fichiers de verrouillage. 18 avis Composer touchent 7 paquets de production. npm signale 7 vulnérabilités. Exploitabilité dans la boutique non établie.
303. **Vulnerable frontend dependency** — Avis confirmés par les audits précédents de cette session sur les fichiers de verrouillage. 18 avis Composer touchent 7 paquets de production. npm signale 7 vulnérabilités. Exploitabilité dans la boutique non établie.
304. **Vulnerable server dependency** — Avis confirmés par les audits précédents de cette session sur les fichiers de verrouillage. 18 avis Composer touchent 7 paquets de production. npm signale 7 vulnérabilités. Exploitabilité dans la boutique non établie.
305. **Dependency confusion risk** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
306. **Unpinned dependency version** — Contrôle observé. composer.lock et package-lock.json sont présents. Leur utilisation effective dépend du déploiement.
307. **Malicious/untrusted package source** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
308. **Exposed package registry credentials** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
309. **CI/CD secrets exposed** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
310. **Build artifacts exposed** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
311. **Development configuration deployed** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
312. **Test credentials deployed** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
313. **Container configuration weakness** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
314. **Cloud storage exposure** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
315. **Infrastructure secrets in source/config** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
316. **Web LLM prompt injection** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
317. **Indirect prompt injection** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
318. **Sensitive information disclosure through AI feature** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
319. **Excessive agency in AI-integrated feature** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
320. **Unsafe tool/function invocation by AI** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.

## Points 321 à 340

321. **AI output used without validation** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
322. **Retrieval/data-source poisoning** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
323. **GraphQL authorization inconsistency** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
324. **GraphQL alias/batching abuse** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
325. **API schema exposure** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
326. **Web cache deception** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
327. **HTTP/2-specific desynchronization** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
328. **Request tunneling** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
329. **Response queue poisoning** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
330. **Browser-powered desynchronization** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
331. **Information disclosure → credential exposure** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
332. **Credential exposure → account takeover** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
333. **IDOR → sensitive data exposure** — Contrôle partiel. Sur les commandes examinées, AccountController et CheckoutController filtrent par propriétaire. Admin/OrderController contrôle la propriété du PDF ou exige la route admin protégée.
334. **IDOR → privilege escalation** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
335. **XSS → account/session impact** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
336. **SSRF → internal service access** — À vérifier. SupabaseAuthClient construit la destination depuis la configuration serveur. Aucun accès interne démontré. Routage et filtrage réseau de production inconnus.
337. **File upload → code execution** — Risque conditionnel. MediaService::storeUpload accepte les SVG et déplace le contenu original dans public/uploads. Fonction réservée aux administrateurs. Assainissement du SVG et retrait des métadonnées absents à cet endroit. Aucune exécution serveur démontrée.
338. **Path traversal → configuration/secret exposure** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
339. **Prototype pollution → server-side impact** — Surface correspondante non identifiée dans les routes et services Laravel examinés. Périmètre des services hébergés à confirmer séparément.
340. **Authentication weakness → administrative access** — Contrôle observé. routes/web.php et EnsureUserIsAdmin.php imposent une garde séparée, une identité Supabase concordante et un rôle admin vérifié sur chaque route protégée.

## Points 341 à 360

341. **HTTP method differential (GET/POST/PUT/PATCH/DELETE)** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
342. **HTTP method override (`X-HTTP-Method-Override` or equivalent)** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
343. **Duplicate parameter pollution** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
344. **HTTP Parameter Pollution (HPP)** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
345. **JSON vs form-urlencoded parsing difference** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
346. **JSON vs multipart parsing difference** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
347. **Alternative Content-Type handling** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
348. **Content-Type confusion** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
349. **Parameter type confusion (string/number/array/object)** — Défaut de validation observé. CartController::update convertit directement sku et qty en scalaires. Les types inattendus ne sont pas explicitement rejetés. Impact financier non établi.
350. **Missing vs empty parameter behavior** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
351. **Null vs empty-string behavior** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
352. **Array vs scalar parameter behavior** — Défaut de validation observé. CartController::update convertit directement sku et qty en scalaires. Les types inattendus ne sont pas explicitement rejetés. Impact financier non établi.
353. **Object vs scalar parameter behavior** — Défaut de validation observé. CartController::update convertit directement sku et qty en scalaires. Les types inattendus ne sont pas explicitement rejetés. Impact financier non établi.
354. **URL-encoded vs unencoded input difference** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
355. **Double-encoding interpretation difference** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
356. **Unicode normalization discrepancy** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
357. **Case-sensitivity discrepancy** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
358. **Trailing-slash routing discrepancy** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
359. **Path normalization discrepancy** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
360. **Frontend vs backend validation discrepancy** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.

## Points 361 à 380

361. **Proxy vs backend parsing discrepancy** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
362. **Cache vs backend parsing discrepancy** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
363. **Authentication-state differential** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
364. **Role/privilege differential** — Contrôle observé. routes/web.php et EnsureUserIsAdmin.php imposent une garde séparée, une identité Supabase concordante et un rôle admin vérifié sur chaque route protégée.
365. **IPv4/IPv6 interpretation discrepancy** — À vérifier. SupabaseAuthClient construit la destination depuis la configuration serveur. Aucun accès interne démontré. Routage et filtrage réseau de production inconnus.
366. **Duplicate account registration** — Contrôle partiel. RegistrationService exige un courriel confirmé et refuse une autre identité pour un compte déjà lié. La concurrence et la politique d’alias du fournisseur restent à vérifier.
367. **Email case-normalization flaw** — Contrôle partiel. RegistrationService exige un courriel confirmé et refuse une autre identité pour un compte déjà lié. La concurrence et la politique d’alias du fournisseur restent à vérifier.
368. **Username case-normalization flaw** — Contrôle partiel. RegistrationService exige un courriel confirmé et refuse une autre identité pour un compte déjà lié. La concurrence et la politique d’alias du fournisseur restent à vérifier.
369. **Email alias/account confusion** — Contrôle partiel. RegistrationService exige un courriel confirmé et refuse une autre identité pour un compte déjà lié. La concurrence et la politique d’alias du fournisseur restent à vérifier.
370. **Account pre-hijacking condition** — Contrôle partiel. RegistrationService exige un courriel confirmé et refuse une autre identité pour un compte déjà lié. La concurrence et la politique d’alias du fournisseur restent à vérifier.
371. **Registration CSRF** — Contrôle partiel. Groupe web Laravel et exception CSRF explicite pour Stripe dans bootstrap/app.php. Le contrôleur du webhook vérifie la signature. Validation en navigateur non réalisée.
372. **Login CSRF** — Contrôle partiel. Groupe web Laravel et exception CSRF explicite pour Stripe dans bootstrap/app.php. Le contrôleur du webhook vérifie la signature. Validation en navigateur non réalisée.
373. **Email verification bypass** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
374. **Email verification token reuse** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
375. **Email verification token expiration failure** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
376. **Invitation token reuse** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
377. **Invitation token expiration failure** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
378. **Account-linking authorization flaw** — Contrôle partiel. RegistrationService exige un courriel confirmé et refuse une autre identité pour un compte déjà lié. La concurrence et la politique d’alias du fournisseur restent à vérifier.
379. **Password-reset + email-change workflow flaw** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
380. **Session remains active after account deletion** — Risque conditionnel. Les sessions clients Laravel sont indépendantes de Supabase. Les deux contrôleurs de changement de mot de passe ne révoquent pas les autres sessions Laravel. Vérification à deux sessions nécessaire.

## Points 381 à 400

381. **Session remains active after privilege change** — Contrôle observé. routes/web.php et EnsureUserIsAdmin.php imposent une garde séparée, une identité Supabase concordante et un rôle admin vérifié sur chaque route protégée.
382. **Concurrent-session management weakness** — Risque conditionnel. Les sessions clients Laravel sont indépendantes de Supabase. Les deux contrôleurs de changement de mot de passe ne révoquent pas les autres sessions Laravel. Vérification à deux sessions nécessaire.
383. **Recovery-flow authorization weakness** — À vérifier chez Supabase. Le client Laravel délègue cette partie du cycle d’identité. La configuration distante et les traces de validation sont nécessaires.
384. **Recovery-flow user enumeration** — Contrôle partiel. PasswordResetLinkController.php retourne un message commun en cas de retour normal du fournisseur. Délais et erreurs distantes restent à comparer.
385. **Account lifecycle state confusion** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
386. **IDOR in download endpoints** — Contrôle partiel. Sur les commandes examinées, AccountController et CheckoutController filtrent par propriétaire. Admin/OrderController contrôle la propriété du PDF ou exige la route admin protégée.
387. **IDOR in image/avatar endpoints** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
388. **IDOR in export endpoints** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
389. **IDOR in PDF/document generation** — Contrôle partiel. Sur les commandes examinées, AccountController et CheckoutController filtrent par propriétaire. Admin/OrderController contrôle la propriété du PDF ou exige la route admin protégée.
390. **IDOR in notifications** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
391. **IDOR in settings** — Contrôle partiel. Sur les commandes examinées, AccountController et CheckoutController filtrent par propriétaire. Admin/OrderController contrôle la propriété du PDF ou exige la route admin protégée.
392. **IDOR in secondary/legacy API** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
393. **IDOR through alternate HTTP method** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
394. **UUID-based object authorization weakness** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
395. **Bulk-operation authorization weakness** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
396. **Batch endpoint ownership bypass** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
397. **Nested-object authorization bypass** — Contrôle partiel. Sur les commandes examinées, AccountController et CheckoutController filtrent par propriétaire. Admin/OrderController contrôle la propriété du PDF ou exige la route admin protégée.
398. **Parent/child resource authorization mismatch** — Contrôle partiel. Sur les commandes examinées, AccountController et CheckoutController filtrent par propriétaire. Admin/OrderController contrôle la propriété du PDF ou exige la route admin protégée.
399. **Soft-deleted object access** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
400. **Archived object access** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.

## Points 401 à 420

401. **Origin prefix validation flaw** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
402. **Origin suffix validation flaw** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
403. **Regex-based Origin validation flaw** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
404. **Port-based Origin validation flaw** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
405. **HTTP/HTTPS Origin confusion** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
406. **Broad subdomain trust** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
407. **CORS policy inconsistency between endpoints** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
408. **CORS policy inconsistency between methods** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
409. **Null Origin handling weakness** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
410. **Credentialed CORS with unintended trusted origin** — À vérifier sur le frontal de production. Les règles Apache locales ne suffisent pas à établir le comportement du proxy, du cache et des en-têtes réellement servis.
411. **Negative numeric value handling** — Contrôle partiel. CheckoutController et CheckoutService recalculent les montants et fixent XOF côté serveur. Les limites extrêmes restent à valider.
412. **Extremely large numeric value handling** — À vérifier. CartController::sync vérifie le type du tableau extérieur sans plafond explicite à cet endroit. Examiner les limites du service et du frontal.
413. **Floating-point precision issue** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
414. **Integer overflow/underflow condition** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
415. **Empty collection handling** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
416. **Duplicate object handling** — À vérifier. OrderFulfillmentService utilise des transactions et des verrous pour plusieurs transitions. Vérifier les transitions métier permises, les reprises et les demandes simultanées.
417. **Unexpected object state transition** — À vérifier. OrderFulfillmentService utilise des transactions et des verrous pour plusieurs transitions. Vérifier les transitions métier permises, les reprises et les demandes simultanées.
418. **Invalid state accepted by backend** — À vérifier. OrderFulfillmentService utilise des transactions et des verrous pour plusieurs transitions. Vérifier les transitions métier permises, les reprises et les demandes simultanées.
419. **Deleted resource still usable** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
420. **Expired resource still usable** — Indéterminé. Aucune preuve spécifique suffisante recueillie pour conclure sur ce point.
