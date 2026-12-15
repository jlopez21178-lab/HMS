
# Functions

All the files for the functions are inside the PHP folder except for db_connect.php with is directly on the root of asset.

Path to acces it:  /asset/func/php/

Path for db_connect: /asset/

Work still in progress...

## Database connection

  While is true that it could be included in the getter.php for safety reasons is done apart.
  
  To acces this function include the file: db_connect.php

#### get_connection() { data-toc-label="get_connection" } 
  returns a connection with the database with mysqli.

  The connection includes by default the following flags:
    
    MYSQLI_CLIENT_FOUND_ROWS  -> affected_rows will return the number of rows that met the WHERE clause in the query instead of the number of rows changed by an update.

## Getters

To use them include the file: getter.php

#### get_reservation(int|null reservation_id, array|null columns) { data-toc-label="get_reservation" } 
  returns an array with the information about the reservation
  
    reservation_id: -> integer|null optional
      by default null, include it to get a specific reservation

    columns: -> array[string]|null optional
      by default null, include an array with strings with the names of the column to receive only this 

#### get_reservation_extras(int reservation_id) !!DEPRECATED!! { data-toc-label="get_reservation_extras -> !DEPRECATED!" } 
  returns all the extras from the specified reservation

    reservation_id: -> integer required
      id of the reservation

#### get_room(int room_id) { data-toc-label="get_room" }
  returns an array with the information of the room, city and category_code

    room_id: -> integer required
      id of the room selected

#### get_available_room(int category_id, string date_in, string date_out, int room_id) { data-toc-label="get_available_room" }
  returns an array with the room_id and room_number of all available rooms from the hotel the user works between the specified dates

    category_id: -> integer required
      id of the category for the rooms you want to see available

    date_in: -> string required
      string with the starting date

    date_out: -> string required
      string with the ending date
    
    room_id: -> integer required
      id of the selected room, if not included and you wanted to change the room, the selected room would not appear in the list so you can select it again if you decided no to change it

#### get_category(int category_id, array dates) { data-toc-label="get_category" }
  returns an array with the information about category

    category_id: -> integer optional
      id of the selected category you want to get the information

    dates: -> array[string] optional
      array with the date of start and end to see available categories

      form of the array must be:
        ["date_in" => value, "date_out" => value]

#### get_hotel(int|null hotel_id) { data-toc-label="get_hotel" }
  returns an array with all the information of the hotels

    hotel_id: -> integer|null optional
      id of a specific hotel to receive only its information

## Displayer

To use them include the file: display.php

#### display_category_list(array|null category_list, int|null category_selected, bool show_price) { data-toc-label="display_category_list" }
 
#### display_hotel_list(array hotel) { data-toc-label="display_hotel_list" }

#### display_countries_list(string|null country) { data-toc-label="display_countries_list" }

#### display_customer_list(array customer) { data-toc-label="display_customer_list" }

#### display_extras_list(int reservation_id, int days) { data-toc-label="display_extras_list" }

#### display_reservation_list(array reservation) { data-toc-label="display_reservation_list" }

#### display_room_list(array room) { data-toc-label="display_room_list" }

#### display_room(array room) { data-toc-label="display_room" }
