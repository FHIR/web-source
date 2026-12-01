# Resource Behavioral Health Grant Funding Information



## Resource Content

```json
{
  "resourceType" : "StructureDefinition",
  "id" : "bh-grant-info",
  "url" : "http://fhir.org/guides/onc/bhp/StructureDefinition/bh-grant-info",
  "identifier" : [{
    "system" : "urn:ietf:rfc:3986",
    "value" : "urn:oid:2.16.840.1.113883.4.642.40.1001.42.1"
  }],
  "version" : "0.2.0",
  "name" : "BehavioralHealthGrantInfo",
  "title" : "Behavioral Health Grant Funding Information",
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
  "description" : "This profile defines the structure and terminology for Observations related to Program ID, number, and funding type. Feedback is requested throughout this profile, specifically do standard concepts exist for .category, .code, and .value[x]? Also, use of a complex extension to represent both grant number and program ID.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "US",
      "display" : "United States of America"
    }]
  }],
  "fhirVersion" : "4.0.1",
  "mapping" : [{
    "identity" : "sct-concept",
    "uri" : "http://snomed.info/conceptdomain",
    "name" : "SNOMED CT Concept Domain Binding"
  },
  {
    "identity" : "sct-attr",
    "uri" : "http://snomed.org/attributebinding",
    "name" : "SNOMED CT Attribute Binding"
  }],
  "kind" : "resource",
  "abstract" : false,
  "type" : "Observation",
  "baseDefinition" : "http://hl7.org/fhir/us/core/StructureDefinition/us-core-simple-observation|7.0.0",
  "derivation" : "constraint",
  "differential" : {
    "element" : [{
      "id" : "Observation",
      "path" : "Observation"
    },
    {
      "id" : "Observation.extension",
      "path" : "Observation.extension",
      "slicing" : {
        "discriminator" : [{
          "type" : "value",
          "path" : "url"
        }],
        "ordered" : false,
        "rules" : "open"
      }
    },
    {
      "id" : "Observation.extension:program-info",
      "path" : "Observation.extension",
      "sliceName" : "program-info",
      "short" : "Program information including program ID and grant number",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "Extension",
        "profile" : ["http://fhir.org/guides/onc/bhp/StructureDefinition/program-info|0.2.0"]
      }]
    },
    {
      "id" : "Observation.category:bh_funding",
      "path" : "Observation.category",
      "sliceName" : "bh_funding",
      "min" : 0,
      "max" : "*",
      "binding" : {
        "strength" : "required",
        "valueSet" : "http://fhir.org/guides/onc/bhp/ValueSet/bh-funding-types|0.2.0"
      }
    },
    {
      "id" : "Observation.performer",
      "path" : "Observation.performer",
      "type" : [{
        "code" : "Reference",
        "targetProfile" : ["http://hl7.org/fhir/us/core/StructureDefinition/us-core-organization|7.0.0"],
        "_targetProfile" : [{
          "extension" : [{
            "url" : "http://hl7.org/fhir/StructureDefinition/elementdefinition-type-must-support",
            "valueBoolean" : false
          }]
        }]
      }]
    },
    {
      "id" : "Observation.value[x]",
      "path" : "Observation.value[x]",
      "type" : [{
        "extension" : [{
          "url" : "http://hl7.org/fhir/StructureDefinition/elementdefinition-type-must-support",
          "valueBoolean" : true
        }],
        "code" : "CodeableConcept"
      }],
      "binding" : {
        "strength" : "required",
        "valueSet" : "http://fhir.org/guides/onc/bhp/ValueSet/bh-funding-types|0.2.0"
      }
    }]
  }
}

```
