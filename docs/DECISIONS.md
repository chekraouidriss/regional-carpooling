# Journal des décisions

## 1er décembre 2026

| Question | Décision et justification |
|---|---|
| Une place peut-elle être revendue après une étape ? | Oui. La capacité est suivie par segment, donc des réservations sur des portions adjacentes peuvent utiliser la même place. |
| Comment calculer le prix d’une portion ? | Le conducteur fixe un prix unitaire pour chaque segment. Le prix d’une réservation est la somme des segments traversés, multipliée par le nombre de places. Le montant est figé à la confirmation. |
| Peut-on modifier les étapes ou les horaires après réservation ? | Dès la première confirmation, le parcours, les horaires, les prix et la capacité sont figés. Le conducteur peut annuler le trajet et en publier un nouveau. Les passagers conservent ainsi les conditions qu’ils avaient acceptées. |
| Peut-on réserver plusieurs places ? | Oui, en une opération atomique, dans la limite des places disponibles sur chaque segment. Une réservation porte sur une seule portion et un seul compte. |
| Qui peut noter qui, et quand ? | Le conducteur et le compte passager peuvent se noter mutuellement après l’arrivée prévue de la portion, si la réservation est toujours confirmée et le trajet non annulé. Une seule note par auteur et par réservation. |

Le passager peut annuler avant son étape d’embarquement. Le conducteur peut annuler avant la première étape du trajet. Dans les deux cas, le paiement simulé est marqué remboursé et les places correspondantes sont libérées. Une demande répétée conserve le même résultat.

La date utilisée pour la recherche est la date locale à l’étape d’embarquement. Les instants en base restent en UTC.
