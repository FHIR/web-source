# Resource Mental Health Clinical Notes



## Resource Content

```json
{
  "resourceType" : "StructureDefinition",
  "id" : "mental-health-clinical-notes",
  "url" : "http://fhir.org/guides/onc/bhp/StructureDefinition/mental-health-clinical-notes",
  "identifier" : [{
    "system" : "urn:ietf:rfc:3986",
    "value" : "urn:oid:2.16.840.1.113883.4.642.40.1001.42.2"
  }],
  "version" : "0.2.0",
  "name" : "MentalHealthClinicalNotes",
  "title" : "Mental Health Clinical Notes",
  "status" : "active",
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
  "description" : "This profile on US Core DocumentReference constrains type to be of five allowable mental health clinical note types via binding to Mental Health Clinical Notes (ValueSet)",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "US",
      "display" : "United States of America"
    }]
  }],
  "fhirVersion" : "4.0.1",
  "mapping" : [{
    "identity" : "fhircomposition",
    "uri" : "http://hl7.org/fhir/composition",
    "name" : "FHIR Composition"
  },
  {
    "identity" : "xds",
    "uri" : "http://ihe.net/xds",
    "name" : "XDS metadata equivalent"
  }],
  "kind" : "resource",
  "abstract" : false,
  "type" : "DocumentReference",
  "baseDefinition" : "http://hl7.org/fhir/us/core/StructureDefinition/us-core-documentreference|7.0.0",
  "derivation" : "constraint",
  "differential" : {
    "element" : [{
      "id" : "DocumentReference",
      "path" : "DocumentReference"
    },
    {
      "id" : "DocumentReference.type",
      "path" : "DocumentReference.type",
      "binding" : {
        "strength" : "required",
        "valueSet" : "http://fhir.org/guides/onc/bhp/ValueSet/mental-health-clinical-note-types|0.2.0"
      }
    }]
  }
}

```
