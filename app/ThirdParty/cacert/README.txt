Mozilla CA certificate bundle, from the Python "certifi" package version 2026.10.18
(https://github.com/certifi/python-certifi), licensed under MPL-2.0.

Used by app/Libraries/FeedImporter.php so that HTTPS feeds can be read on
servers (often Windows/IIS) whose PHP has no certificate bundle configured.
To update: replace cacert.pem with a newer copy from https://curl.se/docs/caextract.html
