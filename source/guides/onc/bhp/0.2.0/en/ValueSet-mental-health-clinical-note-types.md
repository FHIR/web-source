# Resource Mental Health Clinical Note Types



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "mental-health-clinical-note-types",
  "url" : "http://fhir.org/guides/onc/bhp/ValueSet/mental-health-clinical-note-types",
  "identifier" : [{
    "system" : "urn:ietf:rfc:3986",
    "value" : "urn:oid:2.16.840.1.113883.4.642.40.1001.48.2"
  }],
  "version" : "0.2.0",
  "name" : "MentalHealthClinicalNoteTypes",
  "title" : "Mental Health Clinical Note Types",
  "status" : "draft",
  "experimental" : true,
  "date" : "2026-12-01T21:31:53+11:00",
  "publisher" : "ONC",
  "contact" : [{
    "name" : "ONC",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.healthit.gov/"
    },
    {
      "system" : "email",
      "value" : "info@healthit.gov"
    }]
  }],
  "description" : "This ValueSet defines the LOINC codes for Mental Health Clinical Note types.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "US",
      "display" : "United States of America"
    }]
  }],
  "compose" : {
    "include" : [{
      "system" : "http://loinc.org",
      "concept" : [{
        "code" : "34785-6",
        "display" : "Mental Health Consult Note"
      },
      {
        "code" : "78263-1",
        "display" : "Mental health Discharge summary"
      },
      {
        "code" : "78306-8",
        "display" : "Mental Health History and Physical Note"
      },
      {
        "code" : "78472-8",
        "display" : "Mental Health Procedure Note"
      },
      {
        "code" : "34904-3",
        "display" : "Mental Health Progress Note"
      }]
    }]
  }
}

```
