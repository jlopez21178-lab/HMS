
# Functions

All the files for the functions are inside the PHP folder.

Path to acces it:  /asset/func/php/

## Work still in progress...

## Getters

To use them include the file: getter.php

#### get_reservation(int|str reservation_id, array columns)
  returns an array with the information about the reservation
  
    reservation_id: -> integer|string optional
      by default null, include it to get a specific reservation

    columns: -> array[string] optional
      by default null, include an array with strings with the names of the column to receive only this 

#### get_reservation_extras(int reservation_id) -> !!DEPRECATED!!
  returns all the extras from the specified reservation

    reservation_id: -> integer required
      id of the reservation

#### get_room(int room_id)
  returns an array with the information of the room, city and category_code

    room_id: -> integer required
      id of the room selected

#### get_available_room(int category_id, string date_in, string date_out, int|string room_id)
  returns an array with the room_id and room_number of all available rooms from the hotel the user works between the specified dates

    category_id: -> integer required
      id of the category for the rooms you want to see available

    date_in: -> string required
      string with the starting date

    date_out: -> string required
      string with the ending date
    
    room_id: -> integer|string required
      id of the selected room, if not included and you wanted to change the room, the selected room would not appear in the list so you can select it again if you decided no to change it

#### get_category(int category_id, array dates)
  returns an array with the information about category

    category_id: -> integer optional
      id of the selected category you want to get the information

    dates: -> array[string] optional
      array with the date of start and end to see available categories

#### get_hotel(int hotel_id)
  returns an array with all the information of the hotels

    hotel_id: -> integer optional
      id of a specific hotel to receive only its information

## Displayer

To use them include the file: display.php

#### display_