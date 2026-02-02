# Ontwerp

## UML (klassendiagram - tekstueel)

```
TaskController
 - index()
 - create()
 - store()
 - edit()
 - update()
 - delete()
 - validate()

Task (Model)
 - all(filters)
 - find(id)
 - create(data)
 - update(id, data)
 - delete(id)

Category (Model)
 - all()

Relaties:
TaskController gebruikt Task en Category.
```

## ERD (database)

```
categories
---------
id (PK)
name

tasks
-----
id (PK)
title
description
status
due_date
category_id (FK -> categories.id)

Relatie:
categories 1 --- n tasks
```

## Opmerkingen
- Statuswaarden: `open`, `in_progress`, `done`.
- Filteren op status/categorie + zoeken op titel/omschrijving.
