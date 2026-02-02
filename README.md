Zadanie rekrutacyjne wykorzystujące API TMDB napisane w Laravel

Aplikacja łączy się z API TMDB V3 i pobiera wpisy filmów, seriali/serii, oraz gatunków w 3 językach. Filmy i seriale są pobierane z listy popularnych, 50 wpisów filmów oraz 10 seriali. 
Każdy wpis jest pobierany 3 razy w związku z wymogiem wsparcia 3 języków - polskiego, angielskiego, oraz niemieckiego. Wpisy zawierają pola tyłu/nazwy, opisu, daty pierwszej audycji/premiery, wpisy gatunków w postaci ciągu id, oraz języka wpisu. 
Gatunki pobierane są wszystkie, posiadają dodatkową kolumnę typu, ze względu na istnienie dwóch osobnych list dla filmów i seriali.

Pobieranie danych z TMDB odbywa się poprzez użycie komendy php artisan tmdb:fetch, która używa queue i wymagają komendy php artisan queue:work do działania.
API aplikacji pozwala na odczytywanie zgrowadzonych wpisów i posiada wsparcie wyboru języka. Dane filmów i seriali wspierają paginację i są ograniczone do 10 wpisów na stronę.

Do prawidłowego działania, wymagane jest uzupełnienie pliku .env o wpisy TMDB_API_TOKEN oraz TMDB_API_URL. Druga zmienna nie koniecznie musiała być częścią pliku .env, ale była w ten sposób łatwiejsza do znalezienia podczas testów z API v3 or v4. 
URL do zmiennej na dzień dzisiejszy to https://api.themoviedb.org/3.

Aplikacja ma jeszcze zaplanowane dodatkowe funkcje takie jak strona wyświetlająca wpisy filmów poprzez komponent Livewire, or plik Docker. W zależności od czasu i możliwości, będą one dodawane.
