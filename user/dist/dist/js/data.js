{
  "datahub": {
    "created": "2018-05-14T10:49:19.031691",
    "findability": "published",
    "flowid": "JemputData/location_id/2",
    "hash": "921a9dee7de269270376322d821fc003",
    "modified": "2018-05-14T10:50:23.534795",
    "owner": "JemputData",
    "ownerid": "JemputData",
    "stats": {
      "bytes": 106716,
      "rowcount": 516
    }
  },
  "description": "# List of lat/log coordinates for Indonesian cities\n\nThis is a (hopefully) exhaustive list of coordi",
  "id": "JemputData/location_id",
  "licenses": [
    {
      "name": "ODC-PDDL",
      "path": "http://opendatacommons.org/licenses/pddl/",
      "title": "Open Data Commons Public Domain Dedication and License"
    },
    {
      "name": "ODC-By",
      "path": "https://opendatacommons.org/licenses/by/",
      "title": "Open Data Commons Attribution License"
    },
    {
      "name": "ODC-ODbL",
      "path": "https://opendatacommons.org/licenses/odbl/",
      "title": "Open Data Commons Open Database License"
    }
  ],
  "name": "location_id",
  "readme": "# List of lat/log coordinates for Indonesian cities\n\nThis is a (hopefully) exhaustive list of coordinates of Indonesian Cities which is hard to find. Acquired using google's geocoding API.\n\nNote: 'kabko' is short for _kabupaten kota_ which is equivalent to cities in general.\n",
  "resources": [
    {
      "bytes": 424,
      "datahub": {
        "type": "derived/report"
      },
      "description": "Validation report for tabular data",
      "dpp:streamedFrom": "validation_report.json",
      "format": "json",
      "hash": "2a1864b6bd8edf0a7d89186c67788c58",
      "name": "validation_report",
      "path": "https://pkgstore.datahub.io/JemputData/location_id/validation_report/data/2a1864b6bd8edf0a7d89186c67788c58/validation_report.json",
      "profile": "data-resource"
    },
    {
      "bytes": 17260,
      "datahub": {
        "derivedFrom": [
          "list_location_id"
        ],
        "type": "derived/csv"
      },
      "delimiter": ",",
      "dialect": {
        "delimiter": ",",
        "doubleQuote": true,
        "lineTerminator": "\r\n",
        "quoteChar": "\"",
        "skipInitialSpace": false
      },
      "dpp:streamedFrom": "https://s3.amazonaws.com/rawstore.datahub.io/c6dc0f2add58a9a2a3e52034e5a5b3d2.json",
      "encoding": "utf-8",
      "format": "csv",
      "hash": "9b14d713dfcb7c15b14119183e5edea1",
      "mediatype": "application/json",
      "name": "list_location_id_csv",
      "path": "https://pkgstore.datahub.io/JemputData/location_id/list_location_id_csv/data/9b14d713dfcb7c15b14119183e5edea1/list_location_id_csv.csv",
      "pathType": "local",
      "profile": "data-resource",
      "quotechar": "\"",
      "rowcount": 516,
      "schema": {
        "fields": [
          {
            "name": "kabko",
            "type": "string"
          },
          {
            "name": "lat",
            "type": "string"
          },
          {
            "name": "long",
            "type": "string"
          }
        ]
      },
      "signed": true
    },
    {
      "bytes": 34273,
      "datahub": {
        "derivedFrom": [
          "list_location_id"
        ],
        "type": "derived/json"
      },
      "delimiter": ",",
      "dpp:streamedFrom": "https://s3.amazonaws.com/rawstore.datahub.io/c6dc0f2add58a9a2a3e52034e5a5b3d2.json",
      "encoding": "utf-8",
      "format": "json",
      "hash": "f9ca3dbb6c4e53965e04e598d0e005d9",
      "mediatype": "application/json",
      "name": "list_location_id_json",
      "path": "https://pkgstore.datahub.io/JemputData/location_id/list_location_id_json/data/f9ca3dbb6c4e53965e04e598d0e005d9/list_location_id_json.json",
      "pathType": "local",
      "profile": "data-resource",
      "quotechar": "\"",
      "rowcount": 516,
      "schema": {
        "fields": [
          {
            "name": "kabko",
            "type": "string"
          },
          {
            "name": "lat",
            "type": "string"
          },
          {
            "name": "long",
            "type": "string"
          }
        ]
      },
      "signed": true
    },
    {
      "bytes": 25129,
      "datahub": {
        "type": "derived/zip"
      },
      "description": "Compressed versions of dataset. Includes normalized CSV and JSON data with original data and datapackage.json.",
      "dpp:streamedFrom": "/tmp/302.location_id.zip",
      "format": "zip",
      "name": "location_id_zip",
      "path": "https://pkgstore.datahub.io/JemputData/location_id/location_id_zip/data/7c3bd60c9f9366b4d5d668b16f24d22c/location_id_zip.zip",
      "profile": "data-resource"
    },
    {
      "bytes": 29630,
      "datahub": {
        "type": "source/tabular"
      },
      "delimiter": ",",
      "dpp:streamedFrom": "https://s3.amazonaws.com/rawstore.datahub.io/c6dc0f2add58a9a2a3e52034e5a5b3d2.json",
      "encoding": "ISO-8859-9",
      "format": "json",
      "mediatype": "application/json",
      "name": "list_location_id",
      "path": "https://pkgstore.datahub.io/JemputData/location_id/list_location_id/archive/c6dc0f2add58a9a2a3e52034e5a5b3d2/list_location_id.json",
      "pathType": "local",
      "profile": "data-resource",
      "quotechar": "\"",
      "signed": true
    }
  ],
  "title": "List of coordinates of Indonesian cities",
  "views": [
    {
      "datahub": {
        "type": "preview"
      },
      "name": "datahub-preview-list_location_id_csv_preview",
      "resources": [
        "list_location_id"
      ],
      "specType": "table",
      "transform": {
        "limit": 2000
      }
    }
  ]
}