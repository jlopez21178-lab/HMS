# Welcome to Aurelia Grand Hotel documentation

This is the official documentation for the webpage of Aurelia Grand Hotel

## Requirement
    Database:
        MariaDB:    11.4.9         
        Apache:     2.4 

    Project:
        PHP:        8.5
                
    Documentation:
        Python:     3.14.7     
        Pip:        26.2.1
        MkDocs:     1.6.1

## Project layout

    index.php               # Home page.
    form/                   # Structure visible for the users in the web
        room_list.php       # List of all rooms
        ...                 # Other php files
    db/                     # Files for connection with the database and processing
        room_list.php       # Query that will get que list of all rooms
        ... 
    asset/                  
        styles.php          # File with all the styles required
        db_connect.php      # File for the connection with the db
        page_permit.json    # Json with the level of permission each page has
        template/           # Dir with common templates
            error/          # Dir with error pages format
                404.php
                403.php
            header.php
            footer.php
            ...     
        log/                
            user_entry.txt  # Log with all entrys to the web
            extras_history/ # Dir with a record of all json with the prices including the current one
                ...
        img/
            room/
                default.jpg # Img shown in case of error
                ...         # Rest of image of each category and hotel 
            ...
        func/
            php/            # PHP functions created
                ...
            getter/         # Functions to get room/reservations/...
                ...
        ...
    documentation/
        mkdocs.yml          # Config file for the documentation web
        docs/
            index.md        # The documentation homepage.
            ...             # Other markdown pages, images and other files.
