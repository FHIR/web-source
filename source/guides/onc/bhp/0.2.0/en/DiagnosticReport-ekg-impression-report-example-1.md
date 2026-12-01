# Resource ekg-impression-report-example-1 (DiagnosticReport)



## Resource Content

```json
{
  "resourceType" : "DiagnosticReport",
  "id" : "ekg-impression-report-example-1",
  "meta" : {
    "profile" : ["http://hl7.org/fhir/us/core/StructureDefinition/us-core-diagnosticreport-note|6.1.0"]
  },
  "status" : "final",
  "category" : [{
    "coding" : [{
      "system" : "http://loinc.org",
      "code" : "LP29708-2",
      "display" : "Cardiology"
    }],
    "text" : "Cardiology"
  }],
  "code" : {
    "coding" : [{
      "system" : "http://loinc.org",
      "code" : "8601-7",
      "display" : "EKG Impression"
    }],
    "text" : "EKG Impression"
  },
  "subject" : {
    "reference" : "Patient/bh-patient-example",
    "display" : "James Wolff"
  },
  "effectiveDateTime" : "2024-01-02T03:30:46+00:00",
  "result" : [{
    "reference" : "Observation/ekg-observation-example-1"
  }]
}

```
