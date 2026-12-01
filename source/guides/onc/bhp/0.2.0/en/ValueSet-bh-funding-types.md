# Resource Behavioral Health Program Funding Types



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "bh-funding-types",
  "url" : "http://fhir.org/guides/onc/bhp/ValueSet/bh-funding-types",
  "identifier" : [{
    "system" : "urn:ietf:rfc:3986",
    "value" : "urn:oid:2.16.840.1.113883.4.642.40.1001.48.1"
  }],
  "version" : "0.2.0",
  "name" : "BehavioralHealthProgramFundingTypes",
  "title" : "Behavioral Health Program Funding Types",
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
  "description" : "This ValueSet defines coded concepts pertaining to a Behavioral Health program/grant.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "US",
      "display" : "United States of America"
    }]
  }],
  "compose" : {
    "include" : [{
      "system" : "http://fhir.org/guides/onc/bhp/CodeSystem/bh-funding-type-codes",
      "version" : "0.2.0",
      "concept" : [{
        "code" : "discretionary",
        "display" : "Discretionary Funding"
      },
      {
        "code" : "grant-funding-type",
        "display" : "Grant Funding Type"
      },
      {
        "code" : "funding-program-info",
        "display" : "Program Funding Information"
      }]
    }]
  }
}

```
