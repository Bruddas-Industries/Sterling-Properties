# The Arden full-site preview: placeholder photography

No renderings or site photography exist for The Arden yet, so every photo in
`preview-full/` is **stock from Unsplash**. They are hotlinked from
`images.unsplash.com`: nothing is downloaded into the repo, and none of these
photos ships to the WordPress theme. The footer of every page says the
photography is representative stock imagery.

**Licence.** The Unsplash License allows free commercial use with no
attribution. Unsplash+ (paid) photos were excluded when choosing.

**Choosing rules.** The photos follow the branding proposal's vibe board:
warm wood, linen, books, gardens, wooded paths and active couples. Photos
that would misdescribe The Arden were rejected: a pergola with a pool behind
it (there is no pool), city towers outside a gym window, an ocean-view balcony.

**Swapping one.** Replace the photo id everywhere it appears in the HTML
pages (it appears in `src` and `srcset`, and on the home page also in a
`data-img`). When real photography arrives it goes in
`theme/arden-franklin/assets/images/<category>/`, sized as the
`edit-site-dev` skill describes.

| Key | Unsplash photo id | Shows | Used for |
|---|---|---|---|
| living | `1774199679021-db3b421867c3` | Living room, tall wood-framed windows onto trees | Home hero; residences gallery |
| calm | `1774311237295-a65a4c1ff38a` | Quiet living room, wide window onto a wooded yard | Residences hero; carousels |
| kitchen | `1732044790214-2930623d3edc` | White kitchen with island and stainless refrigerator | Carousels; "Quartz Countertops" |
| kitchen2 | `1628745277874-919d8f8ed03a` | Open kitchen, long island, stainless appliances | "Stainless Steel Appliances" |
| bedroom | `1532344214108-1b6d425db572` | Bedroom with white linens and a lamp | Carousels |
| bath | `1600488999585-e4364713b90a` | Vanity with light wood cabinets, double sink | Carousels |
| balcony | `1589307212615-d8eb6af5f27a` | Two white chairs on a sunny terrace | "Balconies" |
| laundry | `1626806787461-102c1bfaaea1` | Front-loading washer beside shelving | "In-Unit Laundry" |
| fitness | `1758957646695-ec8bce3df462` | Fitness room, treadmills facing windows and trees | Amenities: Fitness Center |
| clubroom | `1501685532562-aa6846b14a0e` | Reading corner, armchair, shelves of books | Amenities: Community Clubroom |
| pergola | `1696846912973-3233cc80bf86` | Pergola-covered patio with seating | Amenities hero; Courtyard / Pergola |
| garden | `1788538812851-9aacd4189fa8` | Neighbors tending raised vegetable beds | Home collage; Community Garden |
| dog | `1597046835715-16f81ac132c0` | Two dogs running on a lawn | Home collage; Dog Park |
| road | `1661320214919-bc20f2d78a67` | A lane through tall trees | Amenities: Private Road |
| trail | `1772744874693-c86b6dd87af7` | Sunlight through a forest | Six Mile Run; amenities photo band |
| trail2 | `1785844371637-c57ef44988fd` | Dirt path through green woods | Neighborhood hero |
| rose | `1644929454916-7ba0ce8a5cbb` | White and red roses | Colonial Park |
| canal | `1621698610048-77b8f6fba6da` | Calm canal between autumn trees | The D&R Canal |
| walk | `1614526261628-295d39158f96` | Two people walking a misty meadow path | Home photo band |

The Six Mile Run, Colonial Park and canal photos are **not** those places;
they stand in until local photography is available.

To see a photo full size, open `https://images.unsplash.com/photo-<id>`.
