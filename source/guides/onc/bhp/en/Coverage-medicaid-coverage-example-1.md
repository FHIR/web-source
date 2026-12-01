# Resource medicaid-coverage-example-1 (Coverage)



## Resource Content

```json
{
  "resourceType" : "Coverage",
  "id" : "medicaid-coverage-example-1",
  "meta" : {
    "profile" : ["http://hl7.org/fhir/us/core/StructureDefinition/us-core-coverage|6.1.0"]
  },
  "identifier" : [{
    "type" : {
      "coding" : [{
        "system" : "http://terminology.hl7.org/CodeSystem/v2-0203",
        "code" : "MB",
        "display" : "Member Number"
      }]
    },
    "system" : "http://example.org/fhir/memberidentifier",
    "value" : "88800933501"
  }],
  "status" : "active",
  "type" : {
    "coding" : [{
      "system" : "https://nahdo.org/sopt",
      "code" : "2",
      "display" : "Medicaid"
    }],
    "text" : "Medicaid"
  },
  "subscriberId" : "888009335",
  "beneficiary" : {
    "reference" : "Patient/bh-patient-example"
  },
  "relationship" : {
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/subscriber-relationship",
      "code" : "self"
    }],
    "text" : "Self"
  },
  "period" : {
    "start" : "2024-01-01"
  },
  "payor" : [{
    "reference" : "Organization/fl-medicaid-example-1",
    "display" : "MyACCESS - Florida Medicaid"
  }],
  "class" : [{
    "type" : {
      "coding" : [{
        "system" : "http://terminology.hl7.org/CodeSystem/coverage-class",
        "code" : "group",
        "display" : "Group"
      }],
      "text" : "Group"
    },
    "value" : "Union Group Plan"
  }]
}

```
